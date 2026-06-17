<?php
require_once("tehnoloskeKlase/BaznaKonekcija.php");
require_once("tehnoloskeKlase/BaznaTabela.php");
require_once("tehnoloskeKlase/BaznaTransakcija.php");
require_once("repozitorijumi/UgovorRepo.php");
require_once("repozitorijumi/StavkaRepo.php");
require_once("repozitorijumi/IzvodjacRepo.php");
require_once("model/UgovorModel.php");
require_once("model/StavkaModel.php");
require_once("model/IzvodjacModel.php");

// Kontroler: UgovorKontroler
class UgovorKontroler {

    private $ugovorRepo;
    private $stavkaRepo;
    private $izvodjacRepo;
    private $konekcija;

    public function __construct() {
        $this->konekcija = new Konekcija("tehnoloskeKlase/BaznaParametriKonekcije.xml");
        $this->konekcija->konektujSe();
        $this->ugovorRepo   = new UgovorRepo($this->konekcija,   "UGOVOR");
        $this->stavkaRepo   = new StavkaRepo($this->konekcija,   "STAVKA_RADA");
        $this->izvodjacRepo = new IzvodjacRepo($this->konekcija, "IZVODJAC");
    }

    private function proveriPrijavu() {
        if (!isset($_SESSION['korisnik'])) {
            header("Location: index.php?url=korisnik/prijava");
            exit;
        }
    }

    // prikaz liste ugovora
    public function lista() {
        $this->proveriPrijavu();
        $filter = isset($_GET['filter']) ? trim($_GET['filter']) : '';
        $this->ugovorRepo->DohvatiSveUgovore($filter);
        include("pogledi/ugovor/lista.php");
    }

    // forma za novi ugovor
    public function dodajFormu() {
        $this->proveriPrijavu();
        $this->izvodjacRepo->DohvatiSveIzvodjace();
        $greska = "";
        include("pogledi/ugovor/dodaj.php");
    }

    // snimanje novog ugovora sa stavkama
    public function dodaj() {
        $this->proveriPrijavu();

        // serverska validacija
        $greska = $this->validirajZaglavlje();

        // provera stavki
        $stavkePost = $this->pokupiStavkeIzPosta();
        if (empty($stavkePost)) {
            $greska = "Ugovor mora imati bar jednu stavku rada.";
        }

        // provera poslovnog pravila
        if ($greska == '') {
            $ukupno = 0;
            foreach ($stavkePost as $s) {
                $ukupno += $s['kolicina'] * $s['jed_cena'];
            }
            $budzet = (float)$_POST['odobreni_budzet'];
            if ($ukupno > $budzet) {
                $greska = "Ukupna vrednost stavki (" . number_format($ukupno, 2, ',', '.') .
                          " RSD) prelazi odobreni budžet (" . number_format($budzet, 2, ',', '.') . " RSD).";
            }
        }

        // provera jedinstvenosti
        if ($greska == '') {
            if ($this->ugovorRepo->PostojiBrojUgovora($_POST['broj_ugovora'])) {
                $greska = "Ugovor sa brojem '{$_POST['broj_ugovora']}' već postoji.";
            }
        }

        if ($greska != '') {
            $this->izvodjacRepo->DohvatiSveIzvodjace();
            include("pogledi/ugovor/dodaj.php");
            return;
        }

        // pokreni transakciju
        $transakcija = new Transakcija($this->konekcija);
        $transakcija->zapocniTransakciju();

        $ugovorModel = $this->popuniUgovorModel();

        // asocijacija - ugovor sadrži objekat izvođača
        $izvodjacModel = new IzvodjacModel();
        $izvodjacModel->setIdIzvodjaca((int)$_POST['id_izvodjaca']);
        $ugovorModel->setIzvodjac($izvodjacModel);

        // kompozicija - dodajemo stavke u ugovor pre snimanja
        foreach ($stavkePost as $rb => $s) {
            $stavkaModel = new StavkaModel();
            $stavkaModel->setRedniBroj($rb + 1);
            $stavkaModel->setOpisRada($s['opis']);
            $stavkaModel->setJedinicaMere($s['jed_mere']);
            $stavkaModel->setKolicina($s['kolicina']);
            $stavkaModel->setJedinicnaCena($s['jed_cena']);
            $ugovorModel->dodajStavku($stavkaModel);
        }

        $idUgovora   = $this->ugovorRepo->DodajUgovor($ugovorModel);

        if (!$idUgovora) {
            $transakcija->ponistiTransakciju();
            $greska = "Greška pri snimanju ugovora.";
            $this->izvodjacRepo->DohvatiSveIzvodjace();
            include("pogledi/ugovor/dodaj.php");
            return;
        }

        // snimanje stavki iz modela
        foreach ($ugovorModel->getStavke() as $stavkaModel) {
            $stavkaModel->setIdUgovora($idUgovora);
            $greskaStavka = $this->stavkaRepo->DodajStavkuSP($stavkaModel);
            if ($greskaStavka) {
                $transakcija->ponistiTransakciju();
                $greska = "Greška pri snimanju stavki: " . $greskaStavka;
                $this->izvodjacRepo->DohvatiSveIzvodjace();
                include("pogledi/ugovor/dodaj.php");
                return;
            }
        }

        $transakcija->prihvatiTransakciju();
        header("Location: index.php?url=ugovor/lista");
        exit;
    }

    // prikaz jednog ugovora
    public function prikaz($id) {
        $this->proveriPrijavu();
        $this->ugovorRepo->DohvatiUgovorPoId($id);
        $this->stavkaRepo->DohvatiStavkeUgovora($id);
        include("pogledi/ugovor/prikaz.php");
    }

    // forma za izmenu
    public function izmeniFormu($id) {
        $this->proveriPrijavu();
        $this->ugovorRepo->DohvatiUgovorPoId($id);
        $this->stavkaRepo->DohvatiStavkeUgovora($id);
        $this->izvodjacRepo->DohvatiSveIzvodjace();
        $greska = "";
        include("pogledi/ugovor/izmeni.php");
    }

    // snimanje izmenjenog ugovora
    public function izmeni() {
        $this->proveriPrijavu();

        $id     = (int)$_POST['id_ugovora'];
        $greska = $this->validirajZaglavlje();

        $stavkePost = $this->pokupiStavkeIzPosta();
        if (empty($stavkePost)) {
            $greska = "Ugovor mora imati bar jednu stavku rada.";
        }

        if ($greska == '') {
            $ukupno = 0;
            foreach ($stavkePost as $s) {
                $ukupno += $s['kolicina'] * $s['jed_cena'];
            }
            $budzet = (float)$_POST['odobreni_budzet'];
            if ($ukupno > $budzet) {
                $greska = "Ukupna vrednost stavki (" . number_format($ukupno, 2, ',', '.') .
                          " RSD) prelazi odobreni budžet (" . number_format($budzet, 2, ',', '.') . " RSD).";
            }
        }

        if ($greska == '') {
            if ($this->ugovorRepo->PostojiBrojUgovora($_POST['broj_ugovora'], $id)) {
                $greska = "Ugovor sa brojem '{$_POST['broj_ugovora']}' već postoji.";
            }
        }

        if ($greska != '') {
            $this->ugovorRepo->DohvatiUgovorPoId($id);
            $this->stavkaRepo->DohvatiStavkeUgovora($id);
            $this->izvodjacRepo->DohvatiSveIzvodjace();
            include("pogledi/ugovor/izmeni.php");
            return;
        }

        $transakcija = new Transakcija($this->konekcija);
        $transakcija->zapocniTransakciju();

        $ugovorModel = $this->popuniUgovorModel();
        
        // asocijacija
        $izvodjacModel = new IzvodjacModel();
        $izvodjacModel->setIdIzvodjaca((int)$_POST['id_izvodjaca']);
        $ugovorModel->setIzvodjac($izvodjacModel);

        // kompozicija - punjenje liste stavki u modelu
        foreach ($stavkePost as $rb => $s) {
            $stavkaModel = new StavkaModel();
            $stavkaModel->setRedniBroj($rb + 1);
            $stavkaModel->setOpisRada($s['opis']);
            $stavkaModel->setJedinicaMere($s['jed_mere']);
            $stavkaModel->setKolicina($s['kolicina']);
            $stavkaModel->setJedinicnaCena($s['jed_cena']);
            $ugovorModel->dodajStavku($stavkaModel);
        }
        
        $ugovorModel->setIdUgovora($id);
        $this->ugovorRepo->IzmeniUgovor($ugovorModel);

        // uklanjanje starih stavki, pa unos novih
        $this->stavkaRepo->ObrisiStavkeUgovoraSP($id);

        foreach ($ugovorModel->getStavke() as $stavkaModel) {
            $stavkaModel->setIdUgovora($id);
            $greskaStavka = $this->stavkaRepo->DodajStavkuSP($stavkaModel);
            if ($greskaStavka) {
                $transakcija->ponistiTransakciju();
                $greska = "Greška pri snimanju stavki: " . $greskaStavka;
                $this->ugovorRepo->DohvatiUgovorPoId($id);
                $this->stavkaRepo->DohvatiStavkeUgovora($id);
                $this->izvodjacRepo->DohvatiSveIzvodjace();
                include("pogledi/ugovor/izmeni.php");
                return;
            }
        }

        $transakcija->prihvatiTransakciju();
        header("Location: index.php?url=ugovor/lista");
        exit;
    }

    // uklanjanje ugovora
    public function obrisi($id) {
        $this->proveriPrijavu();
        
        $this->ugovorRepo->ObrisiUgovor($id);
        header("Location: index.php?url=ugovor/lista");
        exit;
    }

    // pomoćne metode
    private function validirajZaglavlje() {
        $obavezna = ['broj_ugovora', 'datum_zakljucenja', 'naziv_investitora',
                     'adresa_investitora', 'lokacija_objekta', 'rok_izvodjenja',
                     'odobreni_budzet', 'id_izvodjaca'];
        foreach ($obavezna as $polje) {
            if (!isset($_POST[$polje]) || trim($_POST[$polje]) == '') {
                return "Sva polja zaglavlja su obavezna.";
            }
        }
        if (!is_numeric($_POST['odobreni_budzet']) || (float)$_POST['odobreni_budzet'] <= 0) {
            return "Odobreni budžet mora biti pozitivan broj.";
        }
        return "";
    }

    private function pokupiStavkeIzPosta() {
        $stavke = array();
        if (!isset($_POST['opis_rada'])) return $stavke;
        $opisi   = $_POST['opis_rada'];
        $jmere   = $_POST['jed_mere'];
        $kolMere = $_POST['kolicina'];
        $cene    = $_POST['jed_cena'];

        for ($i = 0; $i < count($opisi); $i++) {
            $opis = trim($opisi[$i]);
            if ($opis == '') continue;
            if (!is_numeric($kolMere[$i]) || (float)$kolMere[$i] <= 0) continue;
            if (!is_numeric($cene[$i])    || (float)$cene[$i]    <= 0) continue;
            $stavke[] = array(
                'opis'     => $opis,
                'jed_mere' => trim($jmere[$i]),
                'kolicina' => (float)$kolMere[$i],
                'jed_cena' => (float)$cene[$i],
            );
        }
        return $stavke;
    }

    private function popuniUgovorModel() {
        $m = new UgovorModel();
        $m->setBrojUgovora(trim($_POST['broj_ugovora']));
        $m->setDatumZakljucenja(trim($_POST['datum_zakljucenja']));
        $m->setNazivInvestitora(trim($_POST['naziv_investitora']));
        $m->setAdresaInvestitora(trim($_POST['adresa_investitora']));
        $m->setLokacijaObjekta(trim($_POST['lokacija_objekta']));
        $m->setRokIzvodjenja(trim($_POST['rok_izvodjenja']));
        $m->setOdobreniBudzet((float)$_POST['odobreni_budzet']);
        $m->setIdIzvodjaca((int)$_POST['id_izvodjaca']);
        return $m;
    }
}
?>

<?php
require_once("tehnoloskeKlase/BaznaKonekcija.php");
require_once("tehnoloskeKlase/BaznaTabela.php");
require_once("repozitorijumi/KorisnikRepo.php");
require_once("model/KorisnikModel.php");

// Kontroler: KorisnikKontroler
class KorisnikKontroler {

    private $korisnikRepo;

    public function __construct() {
        $k = new Konekcija("tehnoloskeKlase/BaznaParametriKonekcije.xml");
        $k->konektujSe();
        $this->korisnikRepo = new KorisnikRepo($k, "KORISNIK");
    }

    // forma za prijavu
    public function prijava() {
        include("pogledi/prijava/forma.php");
    }

    // provera prijave
    public function proveriPrijavu() {
        $greska = "";

        // validacija na serveru
        $korisnickoIme = isset($_POST['korisnicko_ime']) ? trim($_POST['korisnicko_ime']) : '';
        $sifra         = isset($_POST['sifra'])          ? trim($_POST['sifra'])          : '';

        if ($korisnickoIme == '' || $sifra == '') {
            $greska = "Korisničko ime i šifra su obavezni.";
        } elseif (!$this->korisnikRepo->DaLiPostojiKorisnik($korisnickoIme, $sifra)) {
            $greska = "Pogrešno korisničko ime ili šifra.";
        }

        if ($greska != '') {
            include("pogledi/prijava/forma.php");
        } else {
            $_SESSION['korisnik'] = $this->korisnikRepo
                ->DajImePrezimePrijavljenogKorisnika($korisnickoIme, $sifra);
            header("Location: index.php?url=pocetna/index");
            exit;
        }
    }

    // kraj sesije
    public function odjava() {
        session_destroy();
        header("Location: index.php?url=korisnik/prijava");
        exit;
    }
}
?>

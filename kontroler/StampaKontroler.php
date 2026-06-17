<?php
require_once("tehnoloskeKlase/BaznaKonekcija.php");
require_once("tehnoloskeKlase/BaznaTabela.php");
require_once("repozitorijumi/UgovorRepo.php");
require_once("repozitorijumi/StavkaRepo.php");
require_once("model/UgovorModel.php");
require_once("model/StavkaModel.php");

// Kontroler: StampaKontroler
class StampaKontroler {

    private $ugovorRepo;
    private $stavkaRepo;

    public function __construct() {
        $k = new Konekcija("tehnoloskeKlase/BaznaParametriKonekcije.xml");
        $k->konektujSe();
        $this->ugovorRepo = new UgovorRepo($k, "UGOVOR");
        $this->stavkaRepo = new StavkaRepo($k, "STAVKA_RADA");
    }

    private function proveriPrijavu() {
        if (!isset($_SESSION['korisnik'])) {
            header("Location: index.php?url=korisnik/prijava");
            exit;
        }
    }

    // štampa liste svih ugovora
    public function lista() {
        $this->proveriPrijavu();
        $this->ugovorRepo->DohvatiSveUgovore();
        include("pogledi/stampa/lista.php");
    }

    // forma za izbor ugovora za štampu
    public function parametarskaForma() {
        $this->proveriPrijavu();
        $this->ugovorRepo->DohvatiSveUgovore();
        include("pogledi/stampa/parametarska_forma.php");
    }

    // štampa jednog ugovora
    public function parametarska($id) {
        $this->proveriPrijavu();
        $this->ugovorRepo->DohvatiUgovorPoId($id);
        $this->stavkaRepo->DohvatiStavkeUgovora($id);
        include("pogledi/stampa/dokument.php");
    }
}
?>

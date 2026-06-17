<?php
// Kontroler: PocetnaKontroler
class PocetnaKontroler {

    public function index() {
        if (!isset($_SESSION['korisnik'])) {
            header("Location: index.php?url=korisnik/prijava");
            exit;
        }
        include("pogledi/pocetna.php");
    }
}
?>

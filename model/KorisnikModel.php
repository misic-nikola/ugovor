<?php
// Model: KorisnikModel
class KorisnikModel {
    private $idKorisnika;
    private $prezime;
    private $ime;
    private $korisnickoIme;
    private $sifra;

    public function getIdKorisnika()    { return $this->idKorisnika; }
    public function setIdKorisnika($v)  { $this->idKorisnika = $v; }
    public function getPrezime()        { return $this->prezime; }
    public function setPrezime($v)      { $this->prezime = $v; }
    public function getIme()            { return $this->ime; }
    public function setIme($v)          { $this->ime = $v; }
    public function getKorisnickoIme()  { return $this->korisnickoIme; }
    public function setKorisnickoIme($v){ $this->korisnickoIme = $v; }
    public function getSifra()          { return $this->sifra; }
    public function setSifra($v)        { $this->sifra = $v; }
}
?>

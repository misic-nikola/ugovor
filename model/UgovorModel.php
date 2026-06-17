<?php
// Model: UgovorModel
class UgovorModel {
    private $idUgovora;
    private $brojUgovora;
    private $datumZakljucenja;
    private $nazivInvestitora;
    private $adresaInvestitora;
    private $lokacijaObjekta;
    private $rokIzvodjenja;
    private $odobrenibudzet;
    private $idIzvodjaca;

    // ASOCIJACIJA sa šifarničkom klasom IzvodjacModel
    private $izvodjac;

    // KOMPOZICIJA - lista stavki (objekata klase StavkaModel)
    private $stavke = array();

    public function getIdUgovora()          { return $this->idUgovora; }
    public function setIdUgovora($v)        { $this->idUgovora = $v; }
    public function getBrojUgovora()        { return $this->brojUgovora; }
    public function setBrojUgovora($v)      { $this->brojUgovora = $v; }
    public function getDatumZakljucenja()   { return $this->datumZakljucenja; }
    public function setDatumZakljucenja($v) { $this->datumZakljucenja = $v; }
    public function getNazivInvestitora()   { return $this->nazivInvestitora; }
    public function setNazivInvestitora($v) { $this->nazivInvestitora = $v; }
    public function getAdresaInvestitora()  { return $this->adresaInvestitora; }
    public function setAdresaInvestitora($v){ $this->adresaInvestitora = $v; }
    public function getLokacijaObjekta()    { return $this->lokacijaObjekta; }
    public function setLokacijaObjekta($v) { $this->lokacijaObjekta = $v; }
    public function getRokIzvodjenja()      { return $this->rokIzvodjenja; }
    public function setRokIzvodjenja($v)   { $this->rokIzvodjenja = $v; }
    public function getOdobreniBudzet()     { return $this->odobrenibudzet; }
    public function setOdobreniBudzet($v)  { $this->odobrenibudzet = $v; }
    public function getIdIzvodjaca()        { return $this->idIzvodjaca; }
    public function setIdIzvodjaca($v)      { $this->idIzvodjaca = $v; }

    public function getIzvodjac()           { return $this->izvodjac; }
    public function setIzvodjac($v)         { $this->izvodjac = $v; }

    public function getStavke()             { return $this->stavke; }
    public function dodajStavku(StavkaModel $stavka) {
        $this->stavke[] = $stavka;
    }
    public function ocistiStavke() {
        $this->stavke = array();
    }

    // računa ukupnu vrednost svih stavki
    public function getUkupnaVrednost() {
        $ukupno = 0;
        foreach ($this->stavke as $s) {
            $ukupno += $s->getIznos();
        }
        return $ukupno;
    }
}
?>

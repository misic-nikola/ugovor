<?php
// Model: IzvodjacModel
class IzvodjacModel {
    private $idIzvodjaca;
    private $naziv;
    private $adresa;
    private $pib;

    public function getIdIzvodjaca()   { return $this->idIzvodjaca; }
    public function setIdIzvodjaca($v) { $this->idIzvodjaca = $v; }
    public function getNaziv()         { return $this->naziv; }
    public function setNaziv($v)       { $this->naziv = $v; }
    public function getAdresa()        { return $this->adresa; }
    public function setAdresa($v)      { $this->adresa = $v; }
    public function getPib()           { return $this->pib; }
    public function setPib($v)         { $this->pib = $v; }
}
?>

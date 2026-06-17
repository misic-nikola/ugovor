<?php
// Model: StavkaModel
class StavkaModel {
    private $idStavke;
    private $idUgovora;
    private $redniBroj;
    private $opisRada;
    private $jedinicaMere;
    private $kolicina;
    private $jedinicnaCena;

    public function getIdStavke()       { return $this->idStavke; }
    public function setIdStavke($v)     { $this->idStavke = $v; }
    public function getIdUgovora()      { return $this->idUgovora; }
    public function setIdUgovora($v)    { $this->idUgovora = $v; }
    public function getRedniBroj()      { return $this->redniBroj; }
    public function setRedniBroj($v)    { $this->redniBroj = $v; }
    public function getOpisRada()       { return $this->opisRada; }
    public function setOpisRada($v)     { $this->opisRada = $v; }
    public function getJedinicaMere()   { return $this->jedinicaMere; }
    public function setJedinicaMere($v) { $this->jedinicaMere = $v; }
    public function getKolicina()       { return $this->kolicina; }
    public function setKolicina($v)     { $this->kolicina = $v; }
    public function getJedinicnaCena()  { return $this->jedinicnaCena; }
    public function setJedinicnaCena($v){ $this->jedinicnaCena = $v; }

    public function getIznos() {
        return $this->kolicina * $this->jedinicnaCena;
    }
}
?>

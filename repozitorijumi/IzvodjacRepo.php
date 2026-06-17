<?php
// IzvodjacRepo
class IzvodjacRepo extends Tabela {

    public function DohvatiSveIzvodjace() {
        $this->UcitajSve("`NAZIV`");
    }

    public function DohvatiIzvodjacaPoId($id) {
        $upit = "SELECT * FROM `{$this->NazivBazePodataka}`.`IZVODJAC`
                 WHERE `ID_IZVODJACA` = " . (int)$id;
        $this->UcitajSvePoUpitu($upit);
    }

    public function DodajIzvodjaca(IzvodjacModel $m) {
        $naziv   = addslashes($m->getNaziv());
        $adresa  = addslashes($m->getAdresa());
        $pib     = addslashes($m->getPib());
        $upit = "INSERT INTO `{$this->NazivBazePodataka}`.`IZVODJAC`
                    (`NAZIV`, `ADRESA`, `PIB`)
                 VALUES ('{$naziv}', '{$adresa}', '{$pib}')";
        return $this->IzvrsiAktivanSQLUpit($upit);
    }
}
?>

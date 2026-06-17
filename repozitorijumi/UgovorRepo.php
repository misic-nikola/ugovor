<?php
// UgovorRepo
class UgovorRepo extends Tabela {

    public function DohvatiSveUgovore($filter = '') {
        if ($filter != '') {
            $f = addslashes($filter);
            $upit = "SELECT * FROM `{$this->NazivBazePodataka}`.`PregledUgovora`
                     WHERE `BROJ_UGOVORA` LIKE '%{$f}%'
                        OR `NAZIV_INVESTITORA` LIKE '%{$f}%'
                        OR `NAZIV_IZVODJACA` LIKE '%{$f}%'
                     ORDER BY `DATUM_ZAKLJUCENJA` DESC";
        } else {
            $upit = "SELECT * FROM `{$this->NazivBazePodataka}`.`PregledUgovora`
                     ORDER BY `DATUM_ZAKLJUCENJA` DESC";
        }
        $this->UcitajSvePoUpitu($upit);
    }

    public function DohvatiUgovorPoId($id) {
        $upit = "SELECT * FROM `{$this->NazivBazePodataka}`.`PregledUgovora`
                 WHERE `ID_UGOVORA` = " . (int)$id;
        $this->UcitajSvePoUpitu($upit);
    }

    public function DodajUgovor(UgovorModel $m) {
        $br    = addslashes($m->getBrojUgovora());
        $datum = addslashes($m->getDatumZakljucenja());
        $inv   = addslashes($m->getNazivInvestitora());
        $adr   = addslashes($m->getAdresaInvestitora());
        $lok   = addslashes($m->getLokacijaObjekta());
        $rok   = addslashes($m->getRokIzvodjenja());
        $bud   = (float)$m->getOdobreniBudzet();
        $idIzv = (int)$m->getIdIzvodjaca();

        $upit = "INSERT INTO `{$this->NazivBazePodataka}`.`UGOVOR`
                    (`BROJ_UGOVORA`, `DATUM_ZAKLJUCENJA`, `NAZIV_INVESTITORA`,
                     `ADRESA_INVESTITORA`, `LOKACIJA_OBJEKTA`, `ROK_IZVODJENJA`,
                     `ODOBRENI_BUDZET`, `ID_IZVODJACA`)
                 VALUES
                    ('{$br}', '{$datum}', '{$inv}', '{$adr}', '{$lok}',
                     '{$rok}', {$bud}, {$idIzv})";
        $greska = $this->IzvrsiAktivanSQLUpit($upit);
        if ($greska) return false;
        return $this->DajPoslednjID();
    }

    public function IzmeniUgovor(UgovorModel $m) {
        $br    = addslashes($m->getBrojUgovora());
        $datum = addslashes($m->getDatumZakljucenja());
        $inv   = addslashes($m->getNazivInvestitora());
        $adr   = addslashes($m->getAdresaInvestitora());
        $lok   = addslashes($m->getLokacijaObjekta());
        $rok   = addslashes($m->getRokIzvodjenja());
        $bud   = (float)$m->getOdobreniBudzet();
        $idIzv = (int)$m->getIdIzvodjaca();
        $id    = (int)$m->getIdUgovora();

        $upit = "UPDATE `{$this->NazivBazePodataka}`.`UGOVOR` SET
                    `BROJ_UGOVORA`       = '{$br}',
                    `DATUM_ZAKLJUCENJA`  = '{$datum}',
                    `NAZIV_INVESTITORA`  = '{$inv}',
                    `ADRESA_INVESTITORA` = '{$adr}',
                    `LOKACIJA_OBJEKTA`   = '{$lok}',
                    `ROK_IZVODJENJA`     = '{$rok}',
                    `ODOBRENI_BUDZET`    = {$bud},
                    `ID_IZVODJACA`       = {$idIzv}
                 WHERE `ID_UGOVORA` = {$id}";
        return $this->IzvrsiAktivanSQLUpit($upit);
    }

    public function ObrisiUgovor($id) {
        $upit = "DELETE FROM `{$this->NazivBazePodataka}`.`UGOVOR`
                 WHERE `ID_UGOVORA` = " . (int)$id;
        return $this->IzvrsiAktivanSQLUpit($upit);
    }

    public function PostojiBrojUgovora($br, $izuzetakId = 0) {
        $brm  = addslashes($br);
        $krit = "`BROJ_UGOVORA`='{$brm}' AND `ID_UGOVORA` != " . (int)$izuzetakId;
        return $this->PostojiZapis($krit);
    }
}
?>

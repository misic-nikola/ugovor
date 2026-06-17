<?php
// StavkaRepo
class StavkaRepo extends Tabela {

    public function DohvatiStavkeUgovora($idUgovora) {
        $upit = "SELECT * FROM `{$this->NazivBazePodataka}`.`StavkeUgovora`
                 WHERE `ID_UGOVORA` = " . (int)$idUgovora . "
                 ORDER BY `REDNI_BROJ`";
        $this->UcitajSvePoUpitu($upit);
    }

    // dodavanje stavke putem uskladištene procedure
    public function DodajStavkuSP(StavkaModel $s) {
        $opisRada = addslashes($s->getOpisRada());
        $jm       = addslashes($s->getJedinicaMere());
        $upit = "CALL `{$this->NazivBazePodataka}`.`DodajStavku`(
                    {$s->getIdUgovora()},
                    {$s->getRedniBroj()},
                    '{$opisRada}',
                    '{$jm}',
                    {$s->getKolicina()},
                    {$s->getJedinicnaCena()}
                 )";
        return $this->IzvrsiStoredProceduru($upit);
    }

    // brisanje svih stavki ugovora putem uskladištene procedure
    public function ObrisiStavkeUgovoraSP($idUgovora) {
        $upit = "CALL `{$this->NazivBazePodataka}`.`ObrisiStavkeUgovora`(" . (int)$idUgovora . ")";
        return $this->IzvrsiStoredProceduru($upit);
    }
}
?>

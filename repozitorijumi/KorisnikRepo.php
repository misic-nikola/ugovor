<?php
// Repozitorijum: KorisnikRepo
class KorisnikRepo extends Tabela {

    public function DaLiPostojiKorisnik($korisnickoIme, $sifra) {
        $km = addslashes($korisnickoIme);
        $sm = addslashes($sifra);
        $kriterijum = "`KORISNICKO_IME`='{$km}' AND `SIFRA`='{$sm}'";
        return $this->PostojiZapis($kriterijum);
    }

    public function DajImePrezimePrijavljenogKorisnika($korisnickoIme, $sifra) {
        $km = addslashes($korisnickoIme);
        $sm = addslashes($sifra);
        $kriterijum  = "`KORISNICKO_IME`='{$km}' AND `SIFRA`='{$sm}'";
        $ime     = $this->DajVrednostJednogPoljaPrvogZapisa("`IME`",     $kriterijum, "`ID_KORISNIKA`");
        $prezime = $this->DajVrednostJednogPoljaPrvogZapisa("`PREZIME`", $kriterijum, "`ID_KORISNIKA`");
        return $ime . " " . $prezime;
    }
}
?>

<?php
class Tabela {

    public $OtvorenaKonekcija;
    public $NazivBazePodataka;
    public $NazivTabele;
    public $TipMYSQL;
    public $Kolekcija;
    public $BrojZapisa;
    public $PrviRedZapisa;
    public $ListaZapisa;

    public function __construct($NovaOtvorenaKonekcija, $NoviNazivTabele) {
        $this->OtvorenaKonekcija = $NovaOtvorenaKonekcija;
        $this->NazivBazePodataka = $NovaOtvorenaKonekcija->KompletanNazivBazePodataka;
        $this->NazivTabele       = $NoviNazivTabele;
        $this->TipMYSQL          = $NovaOtvorenaKonekcija->VerzijaMYSQLNaredbi;
        $this->ListaZapisa       = array();
    }

    public function UcitajSve($KriterijumSortiranja) {
        $SQL = "SELECT * FROM `{$this->NazivBazePodataka}`.`{$this->NazivTabele}`
                ORDER BY {$KriterijumSortiranja}";
        $this->IzvrsiUpit($SQL);
    }

    public function UcitajSvePoUpitu($Upit) {
        $this->IzvrsiUpit($Upit);
    }

    public function UcitajSvaPoljaFiltrirano($KriterijumFiltriranja, $KriterijumSortiranja) {
        $SQL = "SELECT * FROM `{$this->NazivBazePodataka}`.`{$this->NazivTabele}`
                WHERE {$KriterijumFiltriranja}
                ORDER BY {$KriterijumSortiranja}";
        $this->IzvrsiUpit($SQL);
    }

    public function UcitajPoljaFiltrirano($Polja, $KriterijumFiltriranja, $KriterijumSortiranja) {
        $SQL = "SELECT {$Polja} FROM `{$this->NazivBazePodataka}`.`{$this->NazivTabele}`
                WHERE {$KriterijumFiltriranja}
                ORDER BY {$KriterijumSortiranja}";
        $this->IzvrsiUpit($SQL);
    }

    private function IzvrsiUpit($SQL) {
        $this->ListaZapisa = array();
        if ($this->TipMYSQL == "mysqli") {
            $this->Kolekcija  = mysqli_query($this->OtvorenaKonekcija->konekcijaDB, $SQL);
            $this->BrojZapisa = mysqli_num_rows($this->Kolekcija);
            // učitavamo OBA formata: numerički (za DajVrednostPoRednomBrojuZapisaPoRBPolja)
            // i asocijativni (za pouzdaniji pristup po nazivu kolone)
            while ($red = mysqli_fetch_array($this->Kolekcija, MYSQLI_BOTH)) {
                $this->ListaZapisa[] = $red;
            }
        } else {
            $this->Kolekcija  = mysql_query($SQL);
            $this->BrojZapisa = mysql_num_rows($this->Kolekcija);
        }
    }

    public function DajVrednostJednogPoljaPrvogZapisa($NazivPolja, $KriterijumFiltriranja, $KriterijumSortiranja) {
        $SQL = "SELECT {$NazivPolja} FROM `{$this->NazivBazePodataka}`.`{$this->NazivTabele}`
                WHERE {$KriterijumFiltriranja}
                ORDER BY {$KriterijumSortiranja}";
        if ($this->TipMYSQL == "mysqli") {
            $kol = mysqli_query($this->OtvorenaKonekcija->konekcijaDB, $SQL);
            $row = mysqli_fetch_array($kol, MYSQLI_NUM);
            return isset($row[0]) ? $row[0] : null;
        } else {
            $kol = mysql_query($SQL);
            return mysql_result($kol, 0, $NazivPolja);
        }
    }

    public function PrebaciKolekcijuUListu($Kolekcija) {
        if ($this->TipMYSQL == "mysqli") {
            return $this->ListaZapisa;
        } else {
            $this->ListaZapisa = array();
            while ($red = mysql_fetch_array($Kolekcija, MYSQL_NUM)) {
                $this->ListaZapisa[] = $red;
            }
            return $this->ListaZapisa;
        }
    }

    // pristup po rednom broju
    public function DajVrednostPoRednomBrojuZapisaPoRBPolja($Kolekcija, $RBZapisa, $RBPolja) {
        if ($this->TipMYSQL == "mysqli") {
            if (isset($this->ListaZapisa[$RBZapisa]) && array_key_exists($RBPolja, $this->ListaZapisa[$RBZapisa])) {
                return $this->ListaZapisa[$RBZapisa][$RBPolja];
            }
            return null;
        } else {
            return mysql_result($Kolekcija, $RBZapisa, $RBPolja);
        }
    }

    // pristup po nazivu kolone - pouzdaniji, ne zavisi od redosleda
    public function DajVrednostPoNazivuPolja($RBZapisa, $NazivPolja) {
        if (isset($this->ListaZapisa[$RBZapisa]) && array_key_exists($NazivPolja, $this->ListaZapisa[$RBZapisa])) {
            return $this->ListaZapisa[$RBZapisa][$NazivPolja];
        }
        return null;
    }

    public function PostojiZapis($KriterijumFiltriranja) {
        $SQL = "SELECT * FROM `{$this->NazivBazePodataka}`.`{$this->NazivTabele}`
                WHERE {$KriterijumFiltriranja}";
        if ($this->TipMYSQL == "mysqli") {
            $kol  = mysqli_query($this->OtvorenaKonekcija->konekcijaDB, $SQL);
            $broj = mysqli_num_rows($kol);
        } else {
            $kol  = mysql_query($SQL);
            $broj = mysql_num_rows($kol);
        }
        return ($broj > 0);
    }

    public function IzvrsiAktivanSQLUpit($Upit) {
        if ($this->TipMYSQL == "mysqli") {
            mysqli_query($this->OtvorenaKonekcija->konekcijaDB, $Upit);
            return mysqli_error($this->OtvorenaKonekcija->konekcijaDB);
        } else {
            mysql_query($Upit, $this->OtvorenaKonekcija->konekcijaMYSQL);
            return mysql_error();
        }
    }

    public function DajPoslednjID() {
        if ($this->TipMYSQL == "mysqli") {
            return mysqli_insert_id($this->OtvorenaKonekcija->konekcijaDB);
        } else {
            return mysql_insert_id($this->OtvorenaKonekcija->konekcijaMYSQL);
        }
    }

    public function IzvrsiStoredProceduru($Upit) {
        if ($this->TipMYSQL == "mysqli") {
            mysqli_query($this->OtvorenaKonekcija->konekcijaDB, $Upit);
            return mysqli_error($this->OtvorenaKonekcija->konekcijaDB);
        } else {
            mysql_query($Upit, $this->OtvorenaKonekcija->konekcijaMYSQL);
            return mysql_error();
        }
    }
}
?>

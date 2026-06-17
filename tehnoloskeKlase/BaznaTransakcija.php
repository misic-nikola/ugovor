<?php
// Bazna klasa: Transakcija
class Transakcija {

    public $OtvorenaKonekcija;
    public $VerzijaMySQLNaredbi;

    public function __construct($NovaOtvorenaKonekcija) {
        $this->OtvorenaKonekcija  = $NovaOtvorenaKonekcija;
        $this->VerzijaMySQLNaredbi = $NovaOtvorenaKonekcija->VerzijaMYSQLNaredbi;
    }

    public function zapocniTransakciju() {
        if ($this->VerzijaMySQLNaredbi == "mysqli") {
            mysqli_begin_transaction($this->OtvorenaKonekcija->konekcijaDB);
        } else {
            mysql_query("BEGIN", $this->OtvorenaKonekcija->konekcijaMYSQL);
        }
    }

    public function prihvatiTransakciju() {
        if ($this->VerzijaMySQLNaredbi == "mysqli") {
            mysqli_commit($this->OtvorenaKonekcija->konekcijaDB);
        } else {
            mysql_query("COMMIT", $this->OtvorenaKonekcija->konekcijaMYSQL);
        }
    }

    public function ponistiTransakciju() {
        if ($this->VerzijaMySQLNaredbi == "mysqli") {
            mysqli_rollback($this->OtvorenaKonekcija->konekcijaDB);
        } else {
            mysql_query("ROLLBACK", $this->OtvorenaKonekcija->konekcijaMYSQL);
        }
    }

    public function proveriGresku() {
        if ($this->VerzijaMySQLNaredbi == "mysqli") {
            return mysqli_error($this->OtvorenaKonekcija->konekcijaDB);
        } else {
            return mysql_error();
        }
    }
}
?>

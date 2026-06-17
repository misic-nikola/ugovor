<?php
// Bazna klasa: Konekcija
class Konekcija {

    public  $konekcijaMYSQL;
    public  $konekcijaDB;
    public  $KompletanNazivBazePodataka;
    public  $VerzijaMYSQLNaredbi;

    private $PutanjaNazivFajlaXMLParametriKonekcije;
    private $host;
    private $korisnik;
    private $sifra;
    private $prefiks_baze_podataka;
    private $naziv_baze_podataka;


    private function UcitajVerzijuMYSQLNaredbi() {
        $VerzijaPHP = phpversion();
        if ($VerzijaPHP < '7.0.0') {
            $this->VerzijaMYSQLNaredbi = "mysql";
        } else {
            $this->VerzijaMYSQLNaredbi = "mysqli";
        }
    }

    private function UcitajParametreKonekcije($putanja) {
        $xml = simplexml_load_file($putanja)
            or die("Greška: Ne postoji fajl BaznaParametriKonekcije.xml");
        $this->host                       = $xml->host;
        $this->korisnik                   = $xml->korisnik;
        $this->sifra                      = $xml->sifra;
        $this->prefiks_baze_podataka      = $xml->prefiks_baze_podataka;
        $this->naziv_baze_podataka        = $xml->naziv_baze_podataka;
        $this->KompletanNazivBazePodataka = $this->prefiks_baze_podataka
                                           . $this->naziv_baze_podataka;
    }

    public function __construct($putanja) {
        $this->PutanjaNazivFajlaXMLParametriKonekcije = $putanja;
        $this->UcitajVerzijuMYSQLNaredbi();
        $this->UcitajParametreKonekcije($putanja);
    }

    public function konektujSe() {
        if ($this->VerzijaMYSQLNaredbi == "mysqli") {
            $this->konekcijaDB = mysqli_connect(
                $this->host, $this->korisnik,
                $this->sifra, $this->KompletanNazivBazePodataka
            );
            if ($this->konekcijaDB) {
                mysqli_set_charset($this->konekcijaDB, "utf8");
            }
        } else {
            $this->konekcijaMYSQL = mysql_connect(
                $this->host, $this->korisnik, $this->sifra
            );
            $this->konekcijaDB = mysql_select_db(
                $this->KompletanNazivBazePodataka, $this->konekcijaMYSQL
            );
            if ($this->konekcijaDB) {
                mysql_query('SET NAMES "utf8"', $this->konekcijaMYSQL);
            }
        }
    }

    public function diskonektujSe() {
        if ($this->VerzijaMYSQLNaredbi == "mysqli") {
            mysqli_close($this->konekcijaDB);
        } else {
            mysql_close($this->konekcijaMYSQL);
        }
    }
}
?>

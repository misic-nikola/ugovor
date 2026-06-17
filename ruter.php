<?php
// Ruter - usmerava zahteve ka odgovarajućem kontroleru

session_start();

$url = "";
if (isset($_GET["url"])) {
    $url = $_GET["url"];
}
if ($url == "") {
    $url = "pocetna/index";
}

$delovi    = explode("/", $url);
$kontrolerIme = ucfirst($delovi[0]) . "Kontroler";
$akcija    = isset($delovi[1]) ? $delovi[1] : "index";
$parametri = array_slice($delovi, 2);

$putanja = "kontroler/" . $kontrolerIme . ".php";

if (file_exists($putanja)) {
    require_once($putanja);
    $kontroler = new $kontrolerIme();
    if (method_exists($kontroler, $akcija)) {
        call_user_func_array(array($kontroler, $akcija), $parametri);
    } else {
        echo "Akcija ne postoji.";
    }
} else {
    echo "Kontroler ne postoji.";
}
?>

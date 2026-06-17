<?php include("pogledi/delovi/zaglavlje.php"); ?>

<div class="kontejner">
    <h1>Dobrodošli, <?php echo htmlspecialchars($_SESSION['korisnik']); ?>!</h1>

    <div class="kartica">
        <h2>Evidencija ugovora o izvođenju građevinskih radova</h2>
        <p style="margin-top:10px; color:#555; line-height:1.6;">
            Aplikacija omogućava evidentiranje ugovora o izvođenju građevinskih radova
            između investitora i izvođača. Svaki ugovor sadrži zaglavlje sa
            podacima o stranama ugovora i specifikaciju stavki radova.
        </p>
        <div style="margin-top:20px; display:flex; gap:12px; flex-wrap:wrap;">
            <a href="index.php?url=ugovor/lista"    class="btn btn-primary">Pregled ugovora</a>
            <a href="index.php?url=ugovor/dodajFormu" class="btn btn-info">Novi ugovor</a>
            <a href="index.php?url=stampa/lista"    class="btn btn-secondary">Štampa</a>
            <a href="index.php?url=stampa/parametarskaForma" class="btn btn-secondary">Parametarska štampa</a>
        </div>
    </div>
</div>

<?php include("pogledi/delovi/podnozje.php"); ?>

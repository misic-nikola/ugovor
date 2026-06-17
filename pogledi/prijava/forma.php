<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Prijava - VP Seminarski</title>
    <link rel="stylesheet" href="/ugovor/css/stil.css">
</head>
<body>

<div class="prijava-kontejner">
    <div class="prijava-naslov">
        <h2>Ugovor o izvođenju radova</h2>
        <p>Prijava korisnika</p>
    </div>

    <div class="kartica">
        <?php if (isset($greska) && $greska != ''): ?>
            <div class="poruka-greska"><?php echo htmlspecialchars($greska); ?></div>
        <?php endif; ?>

        <form method="POST" action="index.php?url=korisnik/proveriPrijavu"
              onsubmit="return validirajPrijavu()">

            <div class="forma-grupa" style="margin-bottom:14px;">
                <label for="korisnicko_ime">Korisničko ime</label>
                <input type="text" id="korisnicko_ime" name="korisnicko_ime"
                       maxlength="30"
                       value="<?php echo isset($_POST['korisnicko_ime'])
                           ? htmlspecialchars($_POST['korisnicko_ime']) : ''; ?>"
                       required>
                <span class="greska-poruka" id="greska_ime"></span>
            </div>

            <div class="forma-grupa" style="margin-bottom:18px;">
                <label for="sifra">Šifra</label>
                <input type="password" id="sifra" name="sifra" maxlength="30" required>
                <span class="greska-poruka" id="greska_sifra"></span>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;">Prijavi se</button>
        </form>
    </div>
</div>

<script>
function validirajPrijavu() {
    var ok = true;
    var ime = document.getElementById('korisnicko_ime').value.trim();
    var sif = document.getElementById('sifra').value.trim();

    document.getElementById('greska_ime').textContent = '';
    document.getElementById('greska_sifra').textContent = '';

    if (ime === '') {
        document.getElementById('greska_ime').textContent = 'Korisničko ime je obavezno.';
        ok = false;
    }
    if (sif === '') {
        document.getElementById('greska_sifra').textContent = 'Šifra je obavezna.';
        ok = false;
    }
    return ok;
}
</script>

</body>
</html>

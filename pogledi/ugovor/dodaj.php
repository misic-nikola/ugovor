<?php include("pogledi/delovi/zaglavlje.php"); ?>

<div class="kontejner">
    <h1>Novi ugovor</h1>

    <?php if (isset($greska) && $greska != ''): ?>
        <div class="poruka-greska"><?php echo htmlspecialchars($greska); ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php?url=ugovor/dodaj" onsubmit="return validirajFormu()">

        
        <div class="kartica">
            <h2>Zaglavlje ugovora</h2>
            <div class="forma-red">
                <div class="forma-grupa">
                    <label>Broj ugovora *</label>
                    <input type="text" name="broj_ugovora" maxlength="20" required
                           value="<?php echo isset($_POST['broj_ugovora']) ? htmlspecialchars($_POST['broj_ugovora']) : ''; ?>">
                    <span class="greska-poruka" id="g_broj"></span>
                </div>
                <div class="forma-grupa">
                    <label>Datum zaključenja *</label>
                    <input type="date" name="datum_zakljucenja" required
                           value="<?php echo isset($_POST['datum_zakljucenja']) ? htmlspecialchars($_POST['datum_zakljucenja']) : date('Y-m-d'); ?>">
                </div>
                <div class="forma-grupa">
                    <label>Rok izvođenja *</label>
                    <input type="date" name="rok_izvodjenja" required
                           value="<?php echo isset($_POST['rok_izvodjenja']) ? htmlspecialchars($_POST['rok_izvodjenja']) : ''; ?>">
                </div>
            </div>
            <div class="forma-red">
                <div class="forma-grupa">
                    <label>Naziv investitora *</label>
                    <input type="text" name="naziv_investitora" maxlength="100" required
                           value="<?php echo isset($_POST['naziv_investitora']) ? htmlspecialchars($_POST['naziv_investitora']) : ''; ?>">
                </div>
                <div class="forma-grupa">
                    <label>Adresa investitora *</label>
                    <input type="text" name="adresa_investitora" maxlength="100" required
                           value="<?php echo isset($_POST['adresa_investitora']) ? htmlspecialchars($_POST['adresa_investitora']) : ''; ?>">
                </div>
            </div>
            <div class="forma-red">
                <div class="forma-grupa">
                    <label>Lokacija objekta *</label>
                    <input type="text" name="lokacija_objekta" maxlength="100" required
                           value="<?php echo isset($_POST['lokacija_objekta']) ? htmlspecialchars($_POST['lokacija_objekta']) : ''; ?>">
                </div>
                <div class="forma-grupa">
                    <label>Izvođač radova *</label>
                    <select name="id_izvodjaca" required>
                        <option value="">-- izaberite --</option>
                        <?php for ($i = 0; $i < $this->izvodjacRepo->BrojZapisa; $i++):
                            $idI  = $this->izvodjacRepo->DajVrednostPoNazivuPolja($i, 'ID_IZVODJACA');
                            $naz  = $this->izvodjacRepo->DajVrednostPoNazivuPolja($i, 'NAZIV');
                            $sel  = (isset($_POST['id_izvodjaca']) && $_POST['id_izvodjaca'] == $idI) ? 'selected' : '';
                        ?>
                            <option value="<?php echo $idI; ?>" <?php echo $sel; ?>>
                                <?php echo htmlspecialchars($naz); ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="forma-grupa">
                    <label>Odobreni budžet (RSD) *</label>
                    <input type="number" name="odobreni_budzet" min="1" step="0.01" required
                           value="<?php echo isset($_POST['odobreni_budzet']) ? htmlspecialchars($_POST['odobreni_budzet']) : ''; ?>">
                    <span class="greska-poruka" id="g_budzet"></span>
                </div>
            </div>
        </div>

        
        <div class="kartica">
            <h2>Stavke rada</h2>
            <p style="color:#888; font-size:12px; margin-bottom:10px;">
                Unesite bar jednu stavku. Prazni redovi se ignorišu.
            </p>
            <div style="overflow-x:auto;">
            <table class="tabela-stavki" id="tblStavke">
                <thead>
                    <tr>
                        <th style="width:30px;">Rb.</th>
                        <th>Opis rada *</th>
                        <th style="width:80px;">Jed. mere</th>
                        <th style="width:90px;">Količina *</th>
                        <th style="width:110px;">Jed. cena (RSD) *</th>
                        <th style="width:110px; text-align:right;">Iznos (RSD)</th>
                        <th style="width:30px;"></th>
                    </tr>
                </thead>
                <tbody id="stavkeBody">
                    <?php
                    $brStavki = 5;
                    if (isset($_POST['opis_rada'])) $brStavki = max(5, count($_POST['opis_rada']) + 1);
                    for ($i = 0; $i < $brStavki; $i++):
                        $opis = isset($_POST['opis_rada'][$i])  ? htmlspecialchars($_POST['opis_rada'][$i])  : '';
                        $jm   = isset($_POST['jed_mere'][$i])   ? htmlspecialchars($_POST['jed_mere'][$i])   : '';
                        $kol  = isset($_POST['kolicina'][$i])   ? htmlspecialchars($_POST['kolicina'][$i])   : '';
                        $cen  = isset($_POST['jed_cena'][$i])   ? htmlspecialchars($_POST['jed_cena'][$i])   : '';
                    ?>
                    <tr>
                        <td style="text-align:center; color:#888;"><?php echo $i+1; ?></td>
                        <td><input type="text" name="opis_rada[]" maxlength="200" value="<?php echo $opis; ?>"></td>
                        <td><input type="text" name="jed_mere[]" maxlength="10"  value="<?php echo $jm; ?>"></td>
                        <td><input type="number" name="kolicina[]" min="0.01" step="0.01" value="<?php echo $kol; ?>" onchange="racunajIznos(this)"></td>
                        <td><input type="number" name="jed_cena[]" min="0.01" step="0.01" value="<?php echo $cen; ?>" onchange="racunajIznos(this)"></td>
                        <td style="text-align:right; font-size:12px;" class="iznos-cell">
                            <?php if ($kol && $cen) echo number_format($kol * $cen, 2, ',', '.'); ?>
                        </td>
                        <td><button type="button" onclick="obrisiRed(this)" style="background:none;border:none;color:#c0392b;cursor:pointer;font-size:16px;">&#x2715;</button></td>
                    </tr>
                    <?php endfor; ?>
                </tbody>
            </table>
            </div>
            <div style="margin-top:10px; display:flex; justify-content:space-between; align-items:center;">
                <button type="button" onclick="dodajRed()" class="btn btn-secondary" style="font-size:12px;">+ Dodaj red</button>
                <div style="font-weight:bold; font-size:14px;">
                    Ukupno: <span id="ukupno">0,00</span> RSD
                    <span id="upozorenje_budzet" style="color:#c0392b; margin-left:10px; display:none;">&#9888; Prelazi budžet!</span>
                </div>
            </div>
        </div>

        <div style="display:flex; gap:12px; margin-bottom:30px;">
            <button type="submit" class="btn btn-primary">Sačuvaj ugovor</button>
            <a href="index.php?url=ugovor/lista" class="btn btn-secondary">Otkaži</a>
        </div>

    </form>
</div>

<script>
var redBroj = <?php echo $brStavki; ?>;

function dodajRed() {
    redBroj++;
    var tbody = document.getElementById('stavkeBody');
    var tr = document.createElement('tr');
    tr.innerHTML =
        '<td style="text-align:center; color:#888;">' + redBroj + '</td>' +
        '<td><input type="text" name="opis_rada[]" maxlength="200"></td>' +
        '<td><input type="text" name="jed_mere[]" maxlength="10"></td>' +
        '<td><input type="number" name="kolicina[]" min="0.01" step="0.01" onchange="racunajIznos(this)"></td>' +
        '<td><input type="number" name="jed_cena[]" min="0.01" step="0.01" onchange="racunajIznos(this)"></td>' +
        '<td style="text-align:right; font-size:12px;" class="iznos-cell"></td>' +
        '<td><button type="button" onclick="obrisiRed(this)" style="background:none;border:none;color:#c0392b;cursor:pointer;font-size:16px;">&#x2715;</button></td>';
    tbody.appendChild(tr);
}

function obrisiRed(btn) {
    var tr = btn.closest('tr');
    tr.parentNode.removeChild(tr);
    azurirajUkupno();
}

function racunajIznos(input) {
    var tr = input.closest('tr');
    var kol  = parseFloat(tr.querySelector('input[name="kolicina[]"]').value) || 0;
    var cena = parseFloat(tr.querySelector('input[name="jed_cena[]"]').value) || 0;
    var iznos = kol * cena;
    var cell = tr.querySelector('.iznos-cell');
    cell.textContent = iznos > 0 ? iznos.toLocaleString('sr-RS', {minimumFractionDigits:2, maximumFractionDigits:2}) : '';
    azurirajUkupno();
}

function azurirajUkupno() {
    var rows = document.querySelectorAll('#stavkeBody tr');
    var ukupno = 0;
    rows.forEach(function(tr) {
        var kol  = parseFloat(tr.querySelector('input[name="kolicina[]"]') ? tr.querySelector('input[name="kolicina[]"]').value : 0) || 0;
        var cena = parseFloat(tr.querySelector('input[name="jed_cena[]"]') ? tr.querySelector('input[name="jed_cena[]"]').value : 0) || 0;
        ukupno += kol * cena;
    });
    document.getElementById('ukupno').textContent = ukupno.toLocaleString('sr-RS', {minimumFractionDigits:2, maximumFractionDigits:2});

    var budzet = parseFloat(document.querySelector('input[name="odobreni_budzet"]').value) || 0;
    var upoz = document.getElementById('upozorenje_budzet');
    upoz.style.display = (budzet > 0 && ukupno > budzet) ? 'inline' : 'none';
}

function validirajFormu() {
    var ok = true;
    document.getElementById('g_broj').textContent = '';
    document.getElementById('g_budzet').textContent = '';

    var br = document.querySelector('input[name="broj_ugovora"]').value.trim();
    if (br === '') {
        document.getElementById('g_broj').textContent = 'Broj ugovora je obavezan.';
        ok = false;
    }

    var bud = parseFloat(document.querySelector('input[name="odobreni_budzet"]').value);
    if (isNaN(bud) || bud <= 0) {
        document.getElementById('g_budzet').textContent = 'Budžet mora biti pozitivan broj.';
        ok = false;
    }

    // provera stavki
    var rows = document.querySelectorAll('#stavkeBody tr');
    var imaStavki = false;
    rows.forEach(function(tr) {
        var opis = tr.querySelector('input[name="opis_rada[]"]');
        var kol  = tr.querySelector('input[name="kolicina[]"]');
        var cena = tr.querySelector('input[name="jed_cena[]"]');
        if (opis && opis.value.trim() !== '' &&
            kol  && parseFloat(kol.value) > 0 &&
            cena && parseFloat(cena.value) > 0) {
            imaStavki = true;
        }
    });
    if (!imaStavki) {
        alert('Unesite bar jednu stavku rada.');
        ok = false;
    }

    return ok;
}

// računanje iznosa
document.querySelectorAll('#stavkeBody tr').forEach(function(tr) {
    var kol  = tr.querySelector('input[name="kolicina[]"]');
    var cena = tr.querySelector('input[name="jed_cena[]"]');
    if (kol && cena) {
        var iznos = (parseFloat(kol.value)||0) * (parseFloat(cena.value)||0);
        if (iznos > 0) {
            tr.querySelector('.iznos-cell').textContent =
                iznos.toLocaleString('sr-RS', {minimumFractionDigits:2, maximumFractionDigits:2});
        }
    }
});
azurirajUkupno();
</script>

<?php include("pogledi/delovi/podnozje.php"); ?>

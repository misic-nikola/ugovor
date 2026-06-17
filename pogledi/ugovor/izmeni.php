<?php include("pogledi/delovi/zaglavlje.php"); ?>

<div class="kontejner">
    <h1>Izmena ugovora</h1>

    <?php if (isset($greska) && $greska != ''): ?>
        <div class="poruka-greska"><?php echo htmlspecialchars($greska); ?></div>
    <?php endif; ?>

    <?php
    $u = $this->ugovorRepo;
    $s = $this->stavkaRepo;

    // ako validacija nije prošla, podaci se uzimaju iz POST-a
    $id       = isset($_POST['id_ugovora'])         ? (int)$_POST['id_ugovora']                                                      : (int)$u->DajVrednostPoNazivuPolja(0, 'ID_UGOVORA');
    $brUg     = isset($_POST['broj_ugovora'])        ? htmlspecialchars($_POST['broj_ugovora'])                                       : htmlspecialchars($u->DajVrednostPoNazivuPolja(0, 'BROJ_UGOVORA'));
    $datum    = isset($_POST['datum_zakljucenja'])   ? htmlspecialchars($_POST['datum_zakljucenja'])                                  : htmlspecialchars($u->DajVrednostPoNazivuPolja(0, 'DATUM_ZAKLJUCENJA'));
    $inv      = isset($_POST['naziv_investitora'])   ? htmlspecialchars($_POST['naziv_investitora'])                                  : htmlspecialchars($u->DajVrednostPoNazivuPolja(0, 'NAZIV_INVESTITORA'));
    $adr      = isset($_POST['adresa_investitora'])  ? htmlspecialchars($_POST['adresa_investitora'])                                 : htmlspecialchars($u->DajVrednostPoNazivuPolja(0, 'ADRESA_INVESTITORA'));
    $lok      = isset($_POST['lokacija_objekta'])    ? htmlspecialchars($_POST['lokacija_objekta'])                                   : htmlspecialchars($u->DajVrednostPoNazivuPolja(0, 'LOKACIJA_OBJEKTA'));
    $rok      = isset($_POST['rok_izvodjenja'])      ? htmlspecialchars($_POST['rok_izvodjenja'])                                     : htmlspecialchars($u->DajVrednostPoNazivuPolja(0, 'ROK_IZVODJENJA'));
    $bud      = isset($_POST['odobreni_budzet'])     ? htmlspecialchars($_POST['odobreni_budzet'])                                    : htmlspecialchars($u->DajVrednostPoNazivuPolja(0, 'ODOBRENI_BUDZET'));
    $idIzv    = isset($_POST['id_izvodjaca'])       ? (int)$_POST['id_izvodjaca']                                                  : (int)$u->DajVrednostPoNazivuPolja(0, 'ID_IZVODJACA');
    ?>

    <form method="POST" action="index.php?url=ugovor/izmeni" onsubmit="return validirajFormu()">
        <input type="hidden" name="id_ugovora" value="<?php echo $id; ?>">

        
        <div class="kartica">
            <h2>Zaglavlje ugovora</h2>
            <div class="forma-red">
                <div class="forma-grupa">
                    <label>Broj ugovora *</label>
                    <input type="text" name="broj_ugovora" maxlength="20" required value="<?php echo $brUg; ?>">
                    <span class="greska-poruka" id="g_broj"></span>
                </div>
                <div class="forma-grupa">
                    <label>Datum zaključenja *</label>
                    <input type="date" name="datum_zakljucenja" required value="<?php echo $datum; ?>">
                </div>
                <div class="forma-grupa">
                    <label>Rok izvođenja *</label>
                    <input type="date" name="rok_izvodjenja" required value="<?php echo $rok; ?>">
                </div>
            </div>
            <div class="forma-red">
                <div class="forma-grupa">
                    <label>Naziv investitora *</label>
                    <input type="text" name="naziv_investitora" maxlength="100" required value="<?php echo $inv; ?>">
                </div>
                <div class="forma-grupa">
                    <label>Adresa investitora *</label>
                    <input type="text" name="adresa_investitora" maxlength="100" required value="<?php echo $adr; ?>">
                </div>
            </div>
            <div class="forma-red">
                <div class="forma-grupa">
                    <label>Lokacija objekta *</label>
                    <input type="text" name="lokacija_objekta" maxlength="100" required value="<?php echo $lok; ?>">
                </div>
                <div class="forma-grupa">
                    <label>Izvođač radova *</label>
                    <select name="id_izvodjaca" required>
                        <option value="">-- izaberite --</option>
                        <?php for ($i = 0; $i < $this->izvodjacRepo->BrojZapisa; $i++):
                            $iId  = $this->izvodjacRepo->DajVrednostPoNazivuPolja($i, 'ID_IZVODJACA');
                            $iNaz = $this->izvodjacRepo->DajVrednostPoNazivuPolja($i, 'NAZIV');
                            // koristimo POST vrednost ako postoji, inače iz baze
                            $selVal = ($idIzv > 0) ? $idIzv : (int)$u->DajVrednostPoNazivuPolja(0, 'ID_IZVODJACA');
                            $sel = ($iId == $selVal) ? 'selected' : '';
                        ?>
                            <option value="<?php echo $iId; ?>" <?php echo $sel; ?>>
                                <?php echo htmlspecialchars($iNaz); ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="forma-grupa">
                    <label>Odobreni budžet (RSD) *</label>
                    <input type="number" name="odobreni_budzet" min="1" step="0.01" required value="<?php echo $bud; ?>">
                    <span class="greska-poruka" id="g_budzet"></span>
                </div>
            </div>
        </div>

        
        <div class="kartica">
            <h2>Stavke rada</h2>
            <p style="color:#888; font-size:12px; margin-bottom:10px;">
                Izmene stavki zamenjuju sve postojeće stavke ovog ugovora.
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
                // ako validacija nije prošla, popuni iz POST-a
                if (isset($_POST['opis_rada'])) {
                    $brR = max(5, count($_POST['opis_rada']) + 1);
                    for ($i = 0; $i < $brR; $i++):
                        $opis = isset($_POST['opis_rada'][$i]) ? htmlspecialchars($_POST['opis_rada'][$i]) : '';
                        $jm   = isset($_POST['jed_mere'][$i])  ? htmlspecialchars($_POST['jed_mere'][$i])  : '';
                        $kol  = isset($_POST['kolicina'][$i])  ? htmlspecialchars($_POST['kolicina'][$i])  : '';
                        $cen  = isset($_POST['jed_cena'][$i])  ? htmlspecialchars($_POST['jed_cena'][$i])  : '';
                ?>
                    <tr>
                        <td style="text-align:center; color:#888;"><?php echo $i+1; ?></td>
                        <td><input type="text" name="opis_rada[]" maxlength="200" value="<?php echo $opis; ?>"></td>
                        <td><input type="text" name="jed_mere[]" maxlength="10"  value="<?php echo $jm; ?>"></td>
                        <td><input type="number" name="kolicina[]" min="0.01" step="0.01" value="<?php echo $kol; ?>" onchange="racunajIznos(this)"></td>
                        <td><input type="number" name="jed_cena[]" min="0.01" step="0.01" value="<?php echo $cen; ?>" onchange="racunajIznos(this)"></td>
                        <td style="text-align:right; font-size:12px;" class="iznos-cell"></td>
                        <td><button type="button" onclick="obrisiRed(this)" style="background:none;border:none;color:#c0392b;cursor:pointer;font-size:16px;">&#x2715;</button></td>
                    </tr>
                <?php endfor;
                } else {
                    // popuni iz baze podataka
                    $brBaze = $s->BrojZapisa;
                    $brR    = max(5, $brBaze + 1);
                    for ($i = 0; $i < $brR; $i++):
                        $opis = ($i < $brBaze) ? htmlspecialchars($s->DajVrednostPoNazivuPolja($i, 'OPIS_RADA')) : '';
                        $jm   = ($i < $brBaze) ? htmlspecialchars($s->DajVrednostPoNazivuPolja($i, 'JEDINICA_MERE')) : '';
                        $kol  = ($i < $brBaze) ? htmlspecialchars($s->DajVrednostPoNazivuPolja($i, 'KOLICINA')) : '';
                        $cen  = ($i < $brBaze) ? htmlspecialchars($s->DajVrednostPoNazivuPolja($i, 'JEDINICNA_CENA')) : '';
                ?>
                    <tr>
                        <td style="text-align:center; color:#888;"><?php echo $i+1; ?></td>
                        <td><input type="text" name="opis_rada[]" maxlength="200" value="<?php echo $opis; ?>"></td>
                        <td><input type="text" name="jed_mere[]" maxlength="10"  value="<?php echo $jm; ?>"></td>
                        <td><input type="number" name="kolicina[]" min="0.01" step="0.01" value="<?php echo $kol; ?>" onchange="racunajIznos(this)"></td>
                        <td><input type="number" name="jed_cena[]" min="0.01" step="0.01" value="<?php echo $cen; ?>" onchange="racunajIznos(this)"></td>
                        <td style="text-align:right; font-size:12px;" class="iznos-cell"></td>
                        <td><button type="button" onclick="obrisiRed(this)" style="background:none;border:none;color:#c0392b;cursor:pointer;font-size:16px;">&#x2715;</button></td>
                    </tr>
                <?php endfor;
                } ?>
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
            <button type="submit" class="btn btn-primary">Sačuvaj izmene</button>
            <a href="index.php?url=ugovor/lista" class="btn btn-secondary">Otkaži</a>
        </div>
    </form>
</div>

<script>
var redBroj = <?php echo $brR; ?>;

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
    btn.closest('tr').remove();
    azurirajUkupno();
}

function racunajIznos(input) {
    var tr   = input.closest('tr');
    var kol  = parseFloat(tr.querySelector('input[name="kolicina[]"]').value) || 0;
    var cena = parseFloat(tr.querySelector('input[name="jed_cena[]"]').value) || 0;
    var iznos = kol * cena;
    tr.querySelector('.iznos-cell').textContent =
        iznos > 0 ? iznos.toLocaleString('sr-RS', {minimumFractionDigits:2, maximumFractionDigits:2}) : '';
    azurirajUkupno();
}

function azurirajUkupno() {
    var ukupno = 0;
    document.querySelectorAll('#stavkeBody tr').forEach(function(tr) {
        var kol  = parseFloat((tr.querySelector('input[name="kolicina[]"]') || {}).value) || 0;
        var cena = parseFloat((tr.querySelector('input[name="jed_cena[]"]') || {}).value) || 0;
        ukupno += kol * cena;
    });
    document.getElementById('ukupno').textContent =
        ukupno.toLocaleString('sr-RS', {minimumFractionDigits:2, maximumFractionDigits:2});
    var budzet = parseFloat(document.querySelector('input[name="odobreni_budzet"]').value) || 0;
    document.getElementById('upozorenje_budzet').style.display =
        (budzet > 0 && ukupno > budzet) ? 'inline' : 'none';
}

function validirajFormu() {
    var ok = true;
    document.getElementById('g_broj').textContent   = '';
    document.getElementById('g_budzet').textContent = '';

    if (document.querySelector('input[name="broj_ugovora"]').value.trim() === '') {
        document.getElementById('g_broj').textContent = 'Broj ugovora je obavezan.';
        ok = false;
    }
    var bud = parseFloat(document.querySelector('input[name="odobreni_budzet"]').value);
    if (isNaN(bud) || bud <= 0) {
        document.getElementById('g_budzet').textContent = 'Budžet mora biti pozitivan broj.';
        ok = false;
    }
    var imaStavki = false;
    document.querySelectorAll('#stavkeBody tr').forEach(function(tr) {
        var opis = (tr.querySelector('input[name="opis_rada[]"]') || {}).value || '';
        var kol  = parseFloat((tr.querySelector('input[name="kolicina[]"]') || {}).value) || 0;
        var cena = parseFloat((tr.querySelector('input[name="jed_cena[]"]') || {}).value) || 0;
        if (opis.trim() !== '' && kol > 0 && cena > 0) imaStavki = true;
    });
    if (!imaStavki) { alert('Unesite bar jednu stavku rada.'); ok = false; }
    return ok;
}

// računanje iznosa
document.querySelectorAll('#stavkeBody tr').forEach(function(tr) {
    var kol  = parseFloat((tr.querySelector('input[name="kolicina[]"]') || {}).value) || 0;
    var cena = parseFloat((tr.querySelector('input[name="jed_cena[]"]') || {}).value) || 0;
    var iznos = kol * cena;
    if (iznos > 0) {
        tr.querySelector('.iznos-cell').textContent =
            iznos.toLocaleString('sr-RS', {minimumFractionDigits:2, maximumFractionDigits:2});
    }
});
azurirajUkupno();
</script>

<?php include("pogledi/delovi/podnozje.php"); ?>

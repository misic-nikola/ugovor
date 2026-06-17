<?php include("pogledi/delovi/zaglavlje.php"); ?>

<div class="kontejner">
    <h1>Parametarska štampa</h1>

    <div class="kartica" style="max-width:500px;">
        <h2>Izbor ugovora za štampu</h2>
        <p style="color:#666; font-size:13px; margin-bottom:16px;">
            Izaberite ugovor koji želite da štampate kao dokument.
        </p>
        <form method="GET" action="index.php">
            <input type="hidden" name="url" value="">
            <div class="forma-grupa" style="margin-bottom:16px;">
                <label for="id_ugovora">Ugovor</label>
                <select id="id_ugovora" name="id_sel" onchange="postaviUrl(this)">
                    <option value="">-- izaberite ugovor --</option>
                    <?php
                    $r = $this->ugovorRepo;
                    for ($i = 0; $i < $r->BrojZapisa; $i++):
                        $id  = $r->DajVrednostPoNazivuPolja($i, 'ID_UGOVORA');
                        $br  = $r->DajVrednostPoNazivuPolja($i, 'BROJ_UGOVORA');
                        $inv = $r->DajVrednostPoNazivuPolja($i, 'NAZIV_INVESTITORA');
                    ?>
                        <option value="<?php echo $id; ?>">
                            <?php echo htmlspecialchars($br . ' - ' . $inv); ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Štampaj dokument</button>
            <a href="index.php?url=stampa/lista" class="btn btn-secondary" style="margin-left:8px;">Štampa spiska</a>
        </form>
    </div>
</div>

<script>
function postaviUrl(sel) {
    var id = sel.value;
    if (id !== '') {
        sel.closest('form').querySelector('input[name="url"]').value = 'stampa/parametarska/' + id;
    }
}
document.querySelector('form').onsubmit = function() {
    var id = document.getElementById('id_ugovora').value;
    if (!id) { alert('Izaberite ugovor.'); return false; }
    return true;
};
</script>

<?php include("pogledi/delovi/podnozje.php"); ?>

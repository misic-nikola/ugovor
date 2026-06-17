<?php include("pogledi/delovi/zaglavlje.php"); ?>

<div class="kontejner">
    <?php
    $u = $this->ugovorRepo;
    $s = $this->stavkaRepo;
    $id    = $u->DajVrednostPoNazivuPolja(0, 'ID_UGOVORA');
    $brUg  = $u->DajVrednostPoNazivuPolja(0, 'BROJ_UGOVORA');
    $datum = $u->DajVrednostPoNazivuPolja(0, 'DATUM_ZAKLJUCENJA');
    $inv   = $u->DajVrednostPoNazivuPolja(0, 'NAZIV_INVESTITORA');
    $adr   = $u->DajVrednostPoNazivuPolja(0, 'ADRESA_INVESTITORA');
    $lok   = $u->DajVrednostPoNazivuPolja(0, 'LOKACIJA_OBJEKTA');
    $rok   = $u->DajVrednostPoNazivuPolja(0, 'ROK_IZVODJENJA');
    $bud   = $u->DajVrednostPoNazivuPolja(0, 'ODOBRENI_BUDZET');
    $izv   = $u->DajVrednostPoNazivuPolja(0, 'NAZIV_IZVODJACA');
    ?>

    <h1>Ugovor: <?php echo htmlspecialchars($brUg); ?></h1>

    <div class="no-print" style="margin-bottom:14px; display:flex; gap:10px;">
        <a href="index.php?url=ugovor/izmeniFormu/<?php echo $id; ?>" class="btn btn-secondary">Izmeni</a>
        <a href="index.php?url=stampa/parametarska/<?php echo $id; ?>" class="btn btn-info" target="_blank">Štampa</a>
        <a href="index.php?url=ugovor/lista" class="btn btn-secondary">Nazad</a>
    </div>

    <div class="kartica">
        <h2>Podaci o ugovoru</h2>
        <table style="width:auto; min-width:500px;">
            <tr><td style="font-weight:bold; width:200px; padding:6px 10px;">Broj ugovora:</td>    <td style="padding:6px 10px;"><?php echo htmlspecialchars($brUg); ?></td></tr>
            <tr><td style="font-weight:bold; padding:6px 10px;">Datum zaključenja:</td>             <td style="padding:6px 10px;"><?php echo htmlspecialchars($datum); ?></td></tr>
            <tr><td style="font-weight:bold; padding:6px 10px;">Investitor:</td>                    <td style="padding:6px 10px;"><?php echo htmlspecialchars($inv); ?></td></tr>
            <tr><td style="font-weight:bold; padding:6px 10px;">Adresa investitora:</td>            <td style="padding:6px 10px;"><?php echo htmlspecialchars($adr); ?></td></tr>
            <tr><td style="font-weight:bold; padding:6px 10px;">Lokacija objekta:</td>              <td style="padding:6px 10px;"><?php echo htmlspecialchars($lok); ?></td></tr>
            <tr><td style="font-weight:bold; padding:6px 10px;">Rok izvođenja:</td>                 <td style="padding:6px 10px;"><?php echo htmlspecialchars($rok); ?></td></tr>
            <tr><td style="font-weight:bold; padding:6px 10px;">Izvođač radova:</td>                <td style="padding:6px 10px;"><?php echo htmlspecialchars($izv); ?></td></tr>
            <tr><td style="font-weight:bold; padding:6px 10px;">Odobreni budžet:</td>               <td style="padding:6px 10px;"><?php echo number_format((float)$bud, 2, ',', '.'); ?> RSD</td></tr>
        </table>
    </div>

    <div class="kartica">
        <h2>Stavke rada</h2>
        <?php if ($s->BrojZapisa == 0): ?>
            <p style="color:#888;">Nema unetih stavki.</p>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th style="width:40px;">Rb.</th>
                    <th>Opis rada</th>
                    <th style="width:80px;">Jed. mere</th>
                    <th style="width:90px; text-align:right;">Količina</th>
                    <th style="width:120px; text-align:right;">Jed. cena (RSD)</th>
                    <th style="width:120px; text-align:right;">Iznos (RSD)</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $ukupno = 0;
            for ($i = 0; $i < $s->BrojZapisa; $i++):
                $rb   = $s->DajVrednostPoNazivuPolja($i, 'REDNI_BROJ');
                $opis = $s->DajVrednostPoNazivuPolja($i, 'OPIS_RADA');
                $jm   = $s->DajVrednostPoNazivuPolja($i, 'JEDINICA_MERE');
                $kol  = $s->DajVrednostPoNazivuPolja($i, 'KOLICINA');
                $cen  = $s->DajVrednostPoNazivuPolja($i, 'JEDINICNA_CENA');
                $izn  = $s->DajVrednostPoNazivuPolja($i, 'IZNOS');
                $ukupno += (float)$izn;
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($rb); ?></td>
                    <td><?php echo htmlspecialchars($opis); ?></td>
                    <td><?php echo htmlspecialchars($jm); ?></td>
                    <td style="text-align:right;"><?php echo number_format((float)$kol, 2, ',', '.'); ?></td>
                    <td style="text-align:right;"><?php echo number_format((float)$cen, 2, ',', '.'); ?></td>
                    <td style="text-align:right;"><?php echo number_format((float)$izn, 2, ',', '.'); ?></td>
                </tr>
            <?php endfor; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="5" style="text-align:right; font-weight:bold; padding:8px 10px;">UKUPNO:</td>
                    <td style="text-align:right; font-weight:bold; padding:8px 10px;"><?php echo number_format($ukupno, 2, ',', '.'); ?> RSD</td>
                </tr>
            </tfoot>
        </table>
        <?php endif; ?>
    </div>
</div>

<?php include("pogledi/delovi/podnozje.php"); ?>

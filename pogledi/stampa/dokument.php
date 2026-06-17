<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Ugovor - štampa</title>
    <link rel="stylesheet" href="/ugovor/css/stil.css">
</head>
<body>

<?php
$u = $this->ugovorRepo;
$s = $this->stavkaRepo;
$brUg  = $u->DajVrednostPoNazivuPolja(0, 'BROJ_UGOVORA');
$datum = $u->DajVrednostPoNazivuPolja(0, 'DATUM_ZAKLJUCENJA');
$inv   = $u->DajVrednostPoNazivuPolja(0, 'NAZIV_INVESTITORA');
$adr   = $u->DajVrednostPoNazivuPolja(0, 'ADRESA_INVESTITORA');
$lok   = $u->DajVrednostPoNazivuPolja(0, 'LOKACIJA_OBJEKTA');
$rok   = $u->DajVrednostPoNazivuPolja(0, 'ROK_IZVODJENJA');
$bud   = $u->DajVrednostPoNazivuPolja(0, 'ODOBRENI_BUDZET');
$izv   = $u->DajVrednostPoNazivuPolja(0, 'NAZIV_IZVODJACA');
?>

<div class="no-print" style="padding:10px 30px; background:#f0f2f5;">
    <button onclick="window.print()" class="btn btn-primary">Štampaj</button>
    <a href="javascript:history.back()" class="btn btn-secondary" style="margin-left:8px;">Nazad</a>
</div>

<div class="stampa-dokument">

    <div class="stampa-zaglavlje">
        <h2>UGOVOR O IZVOĐENJU RADOVA</h2>
        <p style="font-size:13px; margin-top:4px;">Broj: <?php echo htmlspecialchars($brUg); ?></p>
    </div>

    <div class="stampa-meta">
        <div class="stampa-meta-blok">
            <p><strong>INVESTITOR:</strong></p>
            <p><?php echo htmlspecialchars($inv); ?></p>
            <p><?php echo htmlspecialchars($adr); ?></p>
        </div>
        <div class="stampa-meta-blok">
            <p><strong>IZVOĐAČ RADOVA:</strong></p>
            <p><?php echo htmlspecialchars($izv); ?></p>
        </div>
    </div>

    <table style="width:100%; border-collapse:collapse; font-size:12px; margin-bottom:14px;">
        <tr>
            <td style="border:1px solid #999; padding:5px 8px; width:25%; font-weight:bold;">Datum zaključenja:</td>
            <td style="border:1px solid #999; padding:5px 8px; width:25%;"><?php echo htmlspecialchars($datum); ?></td>
            <td style="border:1px solid #999; padding:5px 8px; width:25%; font-weight:bold;">Rok izvođenja:</td>
            <td style="border:1px solid #999; padding:5px 8px; width:25%;"><?php echo htmlspecialchars($rok); ?></td>
        </tr>
        <tr>
            <td style="border:1px solid #999; padding:5px 8px; font-weight:bold;">Lokacija objekta:</td>
            <td style="border:1px solid #999; padding:5px 8px;" colspan="3"><?php echo htmlspecialchars($lok); ?></td>
        </tr>
        <tr>
            <td style="border:1px solid #999; padding:5px 8px; font-weight:bold;">Odobreni budžet:</td>
            <td style="border:1px solid #999; padding:5px 8px;" colspan="3">
                <?php echo number_format((float)$bud, 2, ',', '.'); ?> RSD
            </td>
        </tr>
    </table>

    <p style="font-weight:bold; margin-bottom:6px; font-size:13px;">SPECIFIKACIJA RADOVA:</p>

    <?php $ukupno = 0; ?>
    <table class="stampa-tabela">
        <thead>
            <tr>
                <th style="width:35px;">Rb.</th>
                <th>Opis rada</th>
                <th style="width:60px;">Jed. mere</th>
                <th style="width:70px; text-align:right;">Količina</th>
                <th style="width:100px; text-align:right;">Jed. cena (RSD)</th>
                <th style="width:100px; text-align:right;">Iznos (RSD)</th>
            </tr>
        </thead>
        <tbody>
        <?php for ($i = 0; $i < $s->BrojZapisa; $i++):
            $rb   = $s->DajVrednostPoNazivuPolja($i, 'REDNI_BROJ');
            $opis = $s->DajVrednostPoNazivuPolja($i, 'OPIS_RADA');
            $jm   = $s->DajVrednostPoNazivuPolja($i, 'JEDINICA_MERE');
            $kol  = $s->DajVrednostPoNazivuPolja($i, 'KOLICINA');
            $cen  = $s->DajVrednostPoNazivuPolja($i, 'JEDINICNA_CENA');
            $izn  = $s->DajVrednostPoNazivuPolja($i, 'IZNOS');
            $ukupno += (float)$izn;
        ?>
            <tr>
                <td style="text-align:center;"><?php echo htmlspecialchars($rb); ?></td>
                <td><?php echo htmlspecialchars($opis); ?></td>
                <td style="text-align:center;"><?php echo htmlspecialchars($jm); ?></td>
                <td style="text-align:right;"><?php echo number_format((float)$kol, 2, ',', '.'); ?></td>
                <td style="text-align:right;"><?php echo number_format((float)$cen, 2, ',', '.'); ?></td>
                <td style="text-align:right;"><?php echo number_format((float)$izn, 2, ',', '.'); ?></td>
            </tr>
        <?php endfor; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" style="text-align:right; font-weight:bold; border:1px solid #666; padding:6px 8px;">
                    UKUPNA VREDNOST UGOVORA (RSD):
                </td>
                <td style="text-align:right; font-weight:bold; border:1px solid #666; padding:6px 8px;">
                    <?php echo number_format($ukupno, 2, ',', '.'); ?>
                </td>
            </tr>
        </tfoot>
    </table>

    <div class="stampa-potpisi">
        <div class="stampa-potpis-blok">
            <p>Investitor:</p>
            <div class="stampa-potpis-linija">(potpis i pečat)</div>
        </div>
        <div class="stampa-potpis-blok">
            <p>Izvođač radova:</p>
            <div class="stampa-potpis-linija">(potpis i pečat)</div>
        </div>
    </div>

</div>
</body>
</html>

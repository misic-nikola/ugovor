<?php include("pogledi/delovi/zaglavlje.php"); ?>

<div class="kontejner">
    <h1>Štampa - Spisak ugovora</h1>
    <div class="no-print" style="margin-bottom:16px; display:flex; gap:10px;">
        <button onclick="window.print()" class="btn btn-primary">Štampaj</button>
        <a href="index.php?url=stampa/parametarskaForma" class="btn btn-secondary">Parametarska štampa</a>
        <a href="index.php?url=ugovor/lista" class="btn btn-secondary">Nazad</a>
    </div>

    <div class="stampa-dokument">
        <div class="stampa-zaglavlje">
            <h2>SPISAK UGOVORA O IZVOĐENJU RADOVA</h2>
            <p style="font-size:12px;">Datum štampe: <?php echo date('d.m.Y.'); ?></p>
        </div>

        <table class="stampa-tabela">
            <thead>
                <tr>
                    <th style="width:40px;">Rb.</th>
                    <th>Broj ugovora</th>
                    <th>Investitor</th>
                    <th>Izvođač</th>
                    <th>Datum</th>
                    <th style="text-align:right;">Vrednost (RSD)</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $r = $this->ugovorRepo;
            $ukupnoSvih = 0;
            for ($i = 0; $i < $r->BrojZapisa; $i++):
                $br   = $r->DajVrednostPoNazivuPolja($i, 'BROJ_UGOVORA');
                $inv  = $r->DajVrednostPoNazivuPolja($i, 'NAZIV_INVESTITORA');
                $izv  = $r->DajVrednostPoNazivuPolja($i, 'NAZIV_IZVODJACA');
                $dat  = $r->DajVrednostPoNazivuPolja($i, 'DATUM_ZAKLJUCENJA');
                $vred = $r->DajVrednostPoNazivuPolja($i, 'UKUPNA_VREDNOST');
                $ukupnoSvih += (float)$vred;
            ?>
                <tr>
                    <td style="text-align:center;"><?php echo $i+1; ?></td>
                    <td><?php echo htmlspecialchars($br); ?></td>
                    <td><?php echo htmlspecialchars($inv); ?></td>
                    <td><?php echo htmlspecialchars($izv); ?></td>
                    <td><?php echo htmlspecialchars($dat); ?></td>
                    <td style="text-align:right;"><?php echo number_format((float)$vred, 2, ',', '.'); ?></td>
                </tr>
            <?php endfor; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="5" style="text-align:right; font-weight:bold; border:1px solid #666; padding:6px 8px;">
                        UKUPNO (<?php echo $r->BrojZapisa; ?> ugovor/a):
                    </td>
                    <td style="text-align:right; font-weight:bold; border:1px solid #666; padding:6px 8px;">
                        <?php echo number_format($ukupnoSvih, 2, ',', '.'); ?>
                    </td>
                </tr>
            </tfoot>
        </table>

        <div class="stampa-potpisi">
            <div class="stampa-potpis-blok">
                <p>Odgovorno lice:</p>
                <div class="stampa-potpis-linija">(potpis i pečat)</div>
            </div>
        </div>
    </div>
</div>

<?php include("pogledi/delovi/podnozje.php"); ?>

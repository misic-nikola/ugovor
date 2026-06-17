<?php include("pogledi/delovi/zaglavlje.php"); ?>

<div class="kontejner">
    <h1>Lista ugovora</h1>

    <div class="kartica">
        <form method="GET" action="index.php" class="filter-red">
            <input type="hidden" name="url" value="ugovor/lista">
            <input type="text" name="filter" placeholder="Pretraga po broju, investitoru ili izvođaču..."
                   value="<?php echo htmlspecialchars(isset($_GET['filter']) ? $_GET['filter'] : ''); ?>">
            <button type="submit" class="btn btn-primary">Traži</button>
            <a href="index.php?url=ugovor/lista" class="btn btn-secondary">Svi</a>
            <a href="index.php?url=ugovor/dodajFormu" class="btn btn-info" style="margin-left:auto;">+ Novi ugovor</a>
        </form>
    </div>

    <div class="kartica">
        <?php if ($this->ugovorRepo->BrojZapisa == 0): ?>
            <p style="color:#888;">Nema pronađenih ugovora.</p>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Broj ugovora</th>
                    <th>Investitor</th>
                    <th>Izvođač</th>
                    <th>Datum</th>
                    <th>Rok</th>
                    <th style="text-align:right;">Budžet (RSD)</th>
                    <th style="text-align:right;">Vrednost (RSD)</th>
                    <th>Akcije</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $r = $this->ugovorRepo;
            for ($i = 0; $i < $r->BrojZapisa; $i++):
                $id   = $r->DajVrednostPoNazivuPolja($i, 'ID_UGOVORA');
                $br   = $r->DajVrednostPoNazivuPolja($i, 'BROJ_UGOVORA');
                $dat  = $r->DajVrednostPoNazivuPolja($i, 'DATUM_ZAKLJUCENJA');
                $inv  = $r->DajVrednostPoNazivuPolja($i, 'NAZIV_INVESTITORA');
                $rok  = $r->DajVrednostPoNazivuPolja($i, 'ROK_IZVODJENJA');
                $bud  = $r->DajVrednostPoNazivuPolja($i, 'ODOBRENI_BUDZET');
                $izv  = $r->DajVrednostPoNazivuPolja($i, 'NAZIV_IZVODJACA');
                $vred = $r->DajVrednostPoNazivuPolja($i, 'UKUPNA_VREDNOST');
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($br); ?></td>
                    <td><?php echo htmlspecialchars($inv); ?></td>
                    <td><?php echo htmlspecialchars($izv); ?></td>
                    <td><?php echo htmlspecialchars($dat); ?></td>
                    <td><?php echo htmlspecialchars($rok); ?></td>
                    <td style="text-align:right;"><?php echo number_format((float)$bud,  2, ',', '.'); ?></td>
                    <td style="text-align:right;"><?php echo number_format((float)$vred, 2, ',', '.'); ?></td>
                    <td>
                        <a href="index.php?url=ugovor/prikaz/<?php echo $id; ?>"      class="btn btn-info"      style="padding:4px 10px;font-size:12px;">Prikaz</a>
                        <a href="index.php?url=ugovor/izmeniFormu/<?php echo $id; ?>" class="btn btn-secondary" style="padding:4px 10px;font-size:12px;">Izmeni</a>
                        <a href="index.php?url=ugovor/obrisi/<?php echo $id; ?>"      class="btn btn-danger"    style="padding:4px 10px;font-size:12px;"
                           onclick="return confirm('Da li ste sigurni da želite da obrišete ovaj ugovor?');">Obriši</a>
                    </td>
                </tr>
            <?php endfor; ?>
            </tbody>
        </table>
        <p style="margin-top:10px; font-size:12px; color:#888;">
            Ukupno: <?php echo $r->BrojZapisa; ?> ugovor(a)
        </p>
        <?php endif; ?>
    </div>
</div>

<?php include("pogledi/delovi/podnozje.php"); ?>

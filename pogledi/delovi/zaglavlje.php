<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Ugovor o izvođenju radova</title>
    <link rel="stylesheet" href="/ugovor/css/stil.css">
</head>
<body>

<header>
    <div class="zaglavlje-red">
        <nav>
            <ul>
                <li class="naslov">VP Seminarski</li>
                <?php if (isset($_SESSION['korisnik'])): ?>
                <li><a href="/ugovor/index.php?url=pocetna/index">Početna</a></li>
                <li><a href="/ugovor/index.php?url=ugovor/lista">Ugovori</a></li>
                <li><a href="/ugovor/index.php?url=stampa/lista">Štampa</a></li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php if (isset($_SESSION['korisnik'])): ?>
        <div>
            <a class="odjava-link" href="/ugovor/index.php?url=korisnik/odjava">
                <?php echo htmlspecialchars($_SESSION['korisnik']); ?> | Odjava
            </a>
        </div>
        <?php endif; ?>
    </div>
</header>

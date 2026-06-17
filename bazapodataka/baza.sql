-- Seminarski rad: Evidentiranje ugovora o izvođenju građevinskih radova
-- Predmet: Veb programiranje
-- Student: Mišić Nikola, SI 43/23

CREATE DATABASE IF NOT EXISTS `ugovor_vp` CHARACTER SET utf8 COLLATE utf8_general_ci;

-- TABELA: KORISNIK (nezavisna tabela - za prijavu)
CREATE TABLE `ugovor_vp`.`KORISNIK` (
    `ID_KORISNIKA`   INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `PREZIME`        VARCHAR(50) NOT NULL,
    `IME`            VARCHAR(50) NOT NULL,
    `KORISNICKO_IME` VARCHAR(30) NOT NULL UNIQUE,
    `SIFRA`          VARCHAR(30) NOT NULL
);

-- TABELA: IZVODJAC (šifarski / pomoćna tabela)
CREATE TABLE `ugovor_vp`.`IZVODJAC` (
    `ID_IZVODJACA` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `NAZIV`        VARCHAR(100) NOT NULL,
    `ADRESA`       VARCHAR(100) NOT NULL,
    `PIB`          VARCHAR(9)   NOT NULL UNIQUE
);

-- TABELA: UGOVOR (master / celina)
CREATE TABLE `ugovor_vp`.`UGOVOR` (
    `ID_UGOVORA`         INT           NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `BROJ_UGOVORA`       VARCHAR(20)   NOT NULL UNIQUE,
    `DATUM_ZAKLJUCENJA`  DATE          NOT NULL,
    `NAZIV_INVESTITORA`  VARCHAR(100)  NOT NULL,
    `ADRESA_INVESTITORA` VARCHAR(100)  NOT NULL,
    `LOKACIJA_OBJEKTA`   VARCHAR(100)  NOT NULL,
    `ROK_IZVODJENJA`     DATE          NOT NULL,
    `ODOBRENI_BUDZET`    DECIMAL(15,2) NOT NULL,
    `ID_IZVODJACA`       INT           NOT NULL,
    CONSTRAINT `FK_UGOVOR_IZVODJAC`
        FOREIGN KEY (`ID_IZVODJACA`)
        REFERENCES `ugovor_vp`.`IZVODJAC`(`ID_IZVODJACA`)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

-- TABELA: STAVKA_RADA (detail / deo)
CREATE TABLE `ugovor_vp`.`STAVKA_RADA` (
    `ID_STAVKE`      INT           NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `ID_UGOVORA`     INT           NOT NULL,
    `REDNI_BROJ`     INT           NOT NULL,
    `OPIS_RADA`      VARCHAR(200)  NOT NULL,
    `JEDINICA_MERE`  VARCHAR(10)   NOT NULL,
    `KOLICINA`       DECIMAL(10,2) NOT NULL,
    `JEDINICNA_CENA` DECIMAL(12,2) NOT NULL,
    CONSTRAINT `FK_STAVKA_UGOVOR`
        FOREIGN KEY (`ID_UGOVORA`)
        REFERENCES `ugovor_vp`.`UGOVOR`(`ID_UGOVORA`)
        ON DELETE CASCADE ON UPDATE CASCADE
);

-- POGLED: svi ugovori sa nazivom izvođača i ukupnom vrednošću
CREATE VIEW `ugovor_vp`.`PregledUgovora` AS
    SELECT
        u.`ID_UGOVORA`,
        u.`BROJ_UGOVORA`,
        u.`DATUM_ZAKLJUCENJA`,
        u.`NAZIV_INVESTITORA`,
        u.`ADRESA_INVESTITORA`,
        u.`LOKACIJA_OBJEKTA`,
        u.`ROK_IZVODJENJA`,
        u.`ODOBRENI_BUDZET`,
        u.`ID_IZVODJACA`,
        i.`NAZIV` AS `NAZIV_IZVODJACA`,
        COALESCE(SUM(s.`KOLICINA` * s.`JEDINICNA_CENA`), 0) AS `UKUPNA_VREDNOST`
    FROM `ugovor_vp`.`UGOVOR` u
    INNER JOIN `ugovor_vp`.`IZVODJAC` i ON u.`ID_IZVODJACA` = i.`ID_IZVODJACA`
    LEFT  JOIN `ugovor_vp`.`STAVKA_RADA` s ON u.`ID_UGOVORA` = s.`ID_UGOVORA`
    GROUP BY
        u.`ID_UGOVORA`, u.`BROJ_UGOVORA`, u.`DATUM_ZAKLJUCENJA`,
        u.`NAZIV_INVESTITORA`, u.`ADRESA_INVESTITORA`, u.`LOKACIJA_OBJEKTA`,
        u.`ROK_IZVODJENJA`, u.`ODOBRENI_BUDZET`, u.`ID_IZVODJACA`, i.`NAZIV`;

-- POGLED: stavke rada jednog ugovora
CREATE VIEW `ugovor_vp`.`StavkeUgovora` AS
    SELECT
        s.`ID_STAVKE`,
        s.`ID_UGOVORA`,
        s.`REDNI_BROJ`,
        s.`OPIS_RADA`,
        s.`JEDINICA_MERE`,
        s.`KOLICINA`,
        s.`JEDINICNA_CENA`,
        (s.`KOLICINA` * s.`JEDINICNA_CENA`) AS `IZNOS`
    FROM `ugovor_vp`.`STAVKA_RADA` s
    ORDER BY s.`ID_UGOVORA`, s.`REDNI_BROJ`;

-- STORED PROCEDURA: dodavanje stavke rada
DELIMITER $$
CREATE PROCEDURE `ugovor_vp`.`DodajStavku`(
    IN p_id_ugovora    INT,
    IN p_redni_broj    INT,
    IN p_opis_rada     VARCHAR(200),
    IN p_jed_mere      VARCHAR(10),
    IN p_kolicina      DECIMAL(10,2),
    IN p_jed_cena      DECIMAL(12,2)
)
BEGIN
    INSERT INTO `ugovor_vp`.`STAVKA_RADA`
        (`ID_UGOVORA`, `REDNI_BROJ`, `OPIS_RADA`, `JEDINICA_MERE`, `KOLICINA`, `JEDINICNA_CENA`)
    VALUES
        (p_id_ugovora, p_redni_broj, p_opis_rada, p_jed_mere, p_kolicina, p_jed_cena);
END$$
DELIMITER ;

-- STORED PROCEDURA: brisanje svih stavki ugovora
DELIMITER $$
CREATE PROCEDURE `ugovor_vp`.`ObrisiStavkeUgovora`(
    IN p_id_ugovora INT
)
BEGIN
    DELETE FROM `ugovor_vp`.`STAVKA_RADA`
    WHERE `ID_UGOVORA` = p_id_ugovora;
END$$
DELIMITER ;

-- POČETNI PODACI
INSERT INTO `ugovor_vp`.`KORISNIK` (`PREZIME`, `IME`, `KORISNICKO_IME`, `SIFRA`)
VALUES ('Mišić', 'Nikola', 'nmisic', 'nm');

INSERT INTO `ugovor_vp`.`IZVODJAC` (`NAZIV`, `ADRESA`, `PIB`) VALUES
('Gradnja d.o.o.',   'Bulevar oslobođenja 12, Novi Sad', '101234567'),
('Temeljac a.d.',    'Cara Dušana 5, Zrenjanin',         '202345678'),
('VisokogradnjaPro', 'Kralja Petra 22, Beograd',         '303456789');

INSERT INTO `ugovor_vp`.`UGOVOR`
    (`BROJ_UGOVORA`, `DATUM_ZAKLJUCENJA`, `NAZIV_INVESTITORA`, `ADRESA_INVESTITORA`,
     `LOKACIJA_OBJEKTA`, `ROK_IZVODJENJA`, `ODOBRENI_BUDZET`, `ID_IZVODJACA`)
VALUES
    ('UG-2025-001', '2025-03-01', 'Petrović Marko',    'Zmaj Jovina 3, Novi Sad',
     'Fruškogorska 10, Novi Sad',   '2025-09-01', 8000000.00,  1),
    ('UG-2025-002', '2025-04-15', 'Jovanović d.o.o.', 'Trg slobode 1, Subotica',
     'Industrijska zona, Subotica', '2025-12-31', 15000000.00, 2);

INSERT INTO `ugovor_vp`.`STAVKA_RADA`
    (`ID_UGOVORA`, `REDNI_BROJ`, `OPIS_RADA`, `JEDINICA_MERE`, `KOLICINA`, `JEDINICNA_CENA`)
VALUES
    (1, 1, 'Iskop temelja',                   'm3',  80.00,  4500.00),
    (1, 2, 'Betoniranje temelja',             'm3',  60.00, 18000.00),
    (1, 3, 'Zidanje nosivih zidova',          'm2', 200.00,  6200.00),
    (1, 4, 'Postavljanje krovne konstrukcije','m2', 150.00,  8500.00),
    (2, 1, 'Pripremni radovi',                'pau',  1.00, 500000.00),
    (2, 2, 'Iskop i temelji',                 'm3', 300.00,  5000.00),
    (2, 3, 'Grubi građevinski radovi',        'm2', 800.00,  9500.00);

-- =====================================================
-- HRvijesti — Baza podataka
-- Izvoz za XAMPP / phpMyAdmin
-- =====================================================

CREATE DATABASE IF NOT EXISTS `hrvijesti`
  DEFAULT CHARACTER SET utf8
  DEFAULT COLLATE utf8_croatian_ci;

USE `hrvijesti`;

-- -----------------------------------------------------
-- Tablica: vijesti
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `vijesti` (
  `id`         INT(11)       NOT NULL AUTO_INCREMENT,
  `datum`      VARCHAR(32)   COLLATE utf8_croatian_ci DEFAULT NULL,
  `naslov`     VARCHAR(255)  COLLATE utf8_croatian_ci DEFAULT NULL,
  `sazetak`    TEXT          COLLATE utf8_croatian_ci,
  `tekst`      TEXT          COLLATE utf8_croatian_ci,
  `slika`      VARCHAR(255)  COLLATE utf8_croatian_ci DEFAULT NULL,
  `kategorija` VARCHAR(64)   COLLATE utf8_croatian_ci DEFAULT NULL,
  `arhiva`     TINYINT(1)    DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_croatian_ci;

-- -----------------------------------------------------
-- Tablica: korisnik
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `korisnik` (
  `id`             INT(11)      NOT NULL AUTO_INCREMENT,
  `ime`            VARCHAR(32)  COLLATE utf8_croatian_ci DEFAULT NULL,
  `prezime`        VARCHAR(32)  COLLATE utf8_croatian_ci DEFAULT NULL,
  `korisnicko_ime` VARCHAR(32)  COLLATE utf8_croatian_ci DEFAULT NULL,
  `lozinka`        VARCHAR(255) COLLATE utf8_croatian_ci DEFAULT NULL,
  `razina`         TINYINT(1)   DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `korisnicko_ime` (`korisnicko_ime`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_croatian_ci;

-- -----------------------------------------------------
-- Probni podaci — vijesti
-- -----------------------------------------------------
INSERT INTO `vijesti` (`datum`, `naslov`, `sazetak`, `tekst`, `slika`, `kategorija`, `arhiva`) VALUES
('05.06.2026.', 'Europski parlament izglasao novu direktivu o zaštiti privatnosti', 'Europski parlament usvojio je novu direktivu kojom se uvode stroga pravila zaštite osobnih podataka korisnika na internetu.', 'Europski parlament glasovao je u četvrtak o novoj direktivi koja bi trebala revolucionarizirati način na koji digitalne platforme prikupljaju i koriste osobne podatke korisnika.', 'eu-parlament.jpg', 'europa', 0),
('04.06.2026.', 'Klimatski summit u Bruxellesu: smanjenje emisija za 60%', 'Europske države potpisale su klimatski sporazum kojim se obvezuju na drastično smanjenje emisija stakleničkih plinova.', 'Klimatski summit u Bruxellesu završio je potpisivanjem historijskog sporazuma o smanjenju emisija CO2.', 'klimatski-summit.jpg', 'europa', 0),
('03.06.2026.', 'Sabor usvojio reformu mirovinskog sustava', 'Novosti za buduće umirovljenike od 2027. godine.', 'Hrvatski sabor usvojio je opsežnu reformu mirovinskog sustava koja će promijeniti uvjete umirovljenja za generacije koje dolaze.', 'sabor.jpg', 'politika', 0),
('02.06.2026.', 'Lokalni izbori 2025: analiza rezultata glasača', 'Analiza raspoloženja birača prema regijama.', 'Lokalni izbori 2025. pokazali su zanimljive trendove u biračkom ponašanju.', 'izbori.jpg', 'politika', 1),
('01.06.2026.', 'EU uvodi stroge regulacije za umjetnu inteligenciju', 'Što AI Act znači za europske tehnološke tvrtke.', 'Europska unija donijela je sveobuhvatni zakon o regulaciji umjetne inteligencije.', 'ai-regulacija.jpg', 'kultura', 0);

-- -----------------------------------------------------
-- Probni admin korisnik
-- Lozinka: admin123 (hashirana)
-- -----------------------------------------------------
INSERT INTO `korisnik` (`ime`, `prezime`, `korisnicko_ime`, `lozinka`, `razina`) VALUES
('Admin', 'HRvijesti', 'admin', '$2y$10$example_hash_replace_with_real_hash', 1);

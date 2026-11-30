/*
  Auteur       : KadhimH
  Datum        : 2026-11-26
  Beschrijving : SmilePro database aanmaken en selecteren.
  Opmerkingen  : Zorg ervoor dat MySQL actief is voordat dit script wordt uitgevoerd.
*/
DROP DATABASE IF EXISTS SmilePro;
CREATE DATABASE SmilePro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE SmilePro;


/*
  Auteur       : KadhimH
  Datum        : 2026-11-26
  Beschrijving : Tabel voor alle gebruikers van SmilePro (patiënten en medewerkers).
                 Bevat inloggegevens, rol en status.
  Opmerkingen  : Wachtwoord wordt versleuteld opgeslagen (bcrypt).
*/
CREATE TABLE Gebruiker (
    Id INT NOT NULL AUTO_INCREMENT
    ,Voornaam VARCHAR(100) NOT NULL
    ,Achternaam VARCHAR(100) NOT NULL
    ,Email VARCHAR(100) NOT NULL UNIQUE
    ,Wachtwoord VARCHAR(255) NOT NULL
    ,Rol VARCHAR(50) NOT NULL -- Patient, Tandarts, Tandartsassistent, Mondhygienist, Praktijkmanager
    ,IsActief BIT NOT NULL DEFAULT 1
    ,Opmerking VARCHAR(250) NULL
    ,DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
    ,DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
    ,PRIMARY KEY (Id)
) ENGINE=InnoDB;

/*
  Auteur       : KadhimH
  Datum        : 2026-11-26
  Beschrijving : Tabel voor patiënten van de tandartspraktijk. Bevat
                 identiteits- en contactgegevens van de patiënt.
  Opmerkingen  : Patientnummer is uniek; GebruikerId is optioneel indien een
                 patiënt nog geen online portaalaccount heeft.
*/
CREATE TABLE Patient (
    Id INT NOT NULL AUTO_INCREMENT
    ,GebruikerId INT NULL
    ,Patientnummer VARCHAR(50) NOT NULL UNIQUE
    ,Voornaam VARCHAR(100) NOT NULL
    ,Achternaam VARCHAR(100) NOT NULL
    ,Geboortedatum DATE NOT NULL
    ,Geslacht VARCHAR(20) NULL
    ,Telefoonnummer VARCHAR(20) NOT NULL
    ,Email VARCHAR(100) NULL
    ,Adres VARCHAR(200) NULL
    ,IsActief BIT NOT NULL DEFAULT 1
    ,Opmerking VARCHAR(250) NULL
    ,DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
    ,DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
    ,PRIMARY KEY (Id)
    ,FOREIGN KEY (GebruikerId) REFERENCES Gebruiker(Id) ON DELETE SET NULL
) ENGINE=InnoDB;

/*
  Auteur       : KadhimH
  Datum        : 2026-11-26
  Beschrijving : Tabel voor medewerkers van de praktijk (3 tandartsen,
                 2 mondhygiënisten, 4 tandartsassistenten en praktijkmanager).
  Opmerkingen  : Foreign key verwijst naar Gebruiker.
*/
CREATE TABLE Medewerker (
    Id INT NOT NULL AUTO_INCREMENT
    ,GebruikerId INT NOT NULL
    ,Functie VARCHAR(50) NOT NULL -- Tandarts, Tandartsassistent, Mondhygienist, Praktijkmanager
    ,Specialisatie VARCHAR(100) NULL
    ,BigNummer VARCHAR(50) NULL
    ,IsActief BIT NOT NULL DEFAULT 1
    ,Opmerking VARCHAR(250) NULL
    ,DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
    ,DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
    ,PRIMARY KEY (Id)
    ,FOREIGN KEY (GebruikerId) REFERENCES Gebruiker(Id) ON DELETE CASCADE
) ENGINE=InnoDB;

/*
  Auteur       : KadhimH
  Datum        : 2026-11-26
  Beschrijving : Tabel voor het medisch en tandheelkundig dossier van een
                 patiënt. Bevat allergieën, medicatie, tandstatus en behandelplan.
  Opmerkingen  : Alleen toegankelijk voor bevoegde zorgverleners (AVG).
*/
CREATE TABLE MedischDossier (
    Id INT NOT NULL AUTO_INCREMENT
    ,PatientId INT NOT NULL
    ,Allergieen VARCHAR(255) NULL
    ,Medicatie VARCHAR(255) NULL
    ,Tandstatus VARCHAR(255) NULL
    ,ParodontaleStatus VARCHAR(255) NULL
    ,Behandelplan VARCHAR(500) NULL
    ,MedischeNotities VARCHAR(500) NULL
    ,IsActief BIT NOT NULL DEFAULT 1
    ,Opmerking VARCHAR(250) NULL
    ,DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
    ,DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
    ,PRIMARY KEY (Id)
    ,FOREIGN KEY (PatientId) REFERENCES Patient(Id) ON DELETE CASCADE
) ENGINE=InnoDB;

/*
  Auteur       : KadhimH
  Datum        : 2026-11-26
  Beschrijving : Tabel voor tandheelkundige behandelingen (controles, vullingen,
                 gebitsreiniging, orthodontie en wortelkanaalbehandelingen).
  Opmerkingen  : Tarief is opgeslagen als DECIMAL(6,2) voor nauwkeurige
                 geldbedragen; DuurMinuten bepaalt de eindtijd van een afspraak.
*/
CREATE TABLE Behandeling (
    Id INT NOT NULL AUTO_INCREMENT
    ,Code VARCHAR(20) NOT NULL UNIQUE
    ,Naam VARCHAR(100) NOT NULL
    ,Omschrijving VARCHAR(255) NULL
    ,DuurMinuten INT NOT NULL
    ,Tarief DECIMAL(6,2) NOT NULL
    ,IsActief BIT NOT NULL DEFAULT 1
    ,Opmerking VARCHAR(250) NULL
    ,DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
    ,DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
    ,PRIMARY KEY (Id)
) ENGINE=InnoDB;

/*
  Auteur       : KadhimH
  Datum        : 2026-11-26
  Beschrijving : Koppeltabel tussen Medewerker en Behandeling. Legt vast welke
                 behandelaar bevoegd is om welke behandeling uit te voeren.
  Opmerkingen  : Voorkomt dat bijvoorbeeld een orthodontie- of wortelkanaalbehandeling
                 bij een verkeerde behandelaar wordt ingepland.
*/
CREATE TABLE BehandelaarBehandeling (
    Id INT NOT NULL AUTO_INCREMENT
    ,MedewerkerId INT NOT NULL
    ,BehandelingId INT NOT NULL
    ,IsActief BIT NOT NULL DEFAULT 1
    ,Opmerking VARCHAR(250) NULL
    ,DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
    ,DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
    ,PRIMARY KEY (Id)
    ,UNIQUE KEY UQ_Medewerker_Behandeling (MedewerkerId, BehandelingId)
    ,FOREIGN KEY (MedewerkerId) REFERENCES Medewerker(Id) ON DELETE CASCADE
    ,FOREIGN KEY (BehandelingId) REFERENCES Behandeling(Id) ON DELETE CASCADE
) ENGINE=InnoDB;

/*
  Auteur       : KadhimH
  Datum        : 2026-11-26
  Beschrijving : Tabel voor werktijden en beschikbaarheid van behandelaren
                 per datum en tijdvak (Starttijd en Eindtijd).
  Opmerkingen  : Foreign key verwijst naar Medewerker.
*/
CREATE TABLE Beschikbaarheid (
    Id INT NOT NULL AUTO_INCREMENT
    ,MedewerkerId INT NOT NULL
    ,Datum DATE NOT NULL
    ,Starttijd TIME NOT NULL
    ,Eindtijd TIME NOT NULL
    ,IsBeschikbaar BIT NOT NULL DEFAULT 1
    ,IsActief BIT NOT NULL DEFAULT 1
    ,Opmerking VARCHAR(250) NULL
    ,DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
    ,DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
    ,PRIMARY KEY (Id)
    ,FOREIGN KEY (MedewerkerId) REFERENCES Medewerker(Id) ON DELETE CASCADE
) ENGINE=InnoDB;

/*
  Auteur       : KadhimH
  Datum        : 2026-11-26
  Beschrijving : Tabel voor geplande afspraken tussen patiënt en behandelaar.
                 Bevat datum, starttijd, eindtijd en afspraakstatus.
  Opmerkingen  : Status kan zijn: Gepland, Geaccepteerd, Afgerond of Geannuleerd.
*/
CREATE TABLE Afspraak (
    Id INT NOT NULL AUTO_INCREMENT
    ,PatientId INT NOT NULL
    ,MedewerkerId INT NOT NULL
    ,BehandelingId INT NOT NULL
    ,Datum DATE NOT NULL
    ,Starttijd TIME NOT NULL
    ,Eindtijd TIME NOT NULL
    ,Status VARCHAR(50) NOT NULL DEFAULT 'Gepland' -- Gepland, Geaccepteerd, Afgerond, Geannuleerd
    ,IsActief BIT NOT NULL DEFAULT 1
    ,Opmerking VARCHAR(250) NULL
    ,DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
    ,DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
    ,PRIMARY KEY (Id)
    ,FOREIGN KEY (PatientId) REFERENCES Patient(Id) ON DELETE CASCADE
    ,FOREIGN KEY (MedewerkerId) REFERENCES Medewerker(Id)
    ,FOREIGN KEY (BehandelingId) REFERENCES Behandeling(Id)
) ENGINE=InnoDB;

/*
  Auteur       : KadhimH
  Datum        : 2026-11-26
  Beschrijving : Tabel voor facturen van uitgevoerde of geplande behandelingen.
                 Bevat uniek factuurnummer, factuurdatum, bedrag en betaalstatus.
  Opmerkingen  : Status kan zijn: Openstaand, Betaald of Vervallen.
*/
CREATE TABLE Factuur (
    Id INT NOT NULL AUTO_INCREMENT
    ,PatientId INT NOT NULL
    ,AfspraakId INT NULL
    ,Factuurnummer VARCHAR(50) NOT NULL UNIQUE
    ,Factuurdatum DATE NOT NULL
    ,Bedrag DECIMAL(6,2) NOT NULL
    ,Status VARCHAR(50) NOT NULL DEFAULT 'Openstaand' -- Openstaand, Betaald, Vervallen
    ,IsActief BIT NOT NULL DEFAULT 1
    ,Opmerking VARCHAR(250) NULL
    ,DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
    ,DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
    ,PRIMARY KEY (Id)
    ,FOREIGN KEY (PatientId) REFERENCES Patient(Id) ON DELETE CASCADE
    ,FOREIGN KEY (AfspraakId) REFERENCES Afspraak(Id) ON DELETE SET NULL
) ENGINE=InnoDB;

/*
  Auteur       : KadhimH
  Datum        : 2026-11-26
  Beschrijving : Tabel voor meldingen, behandeladviezen en mondzorgtips voor
                 patiënten in SmilePro.
  Opmerkingen  : IsGelezen geeft aan of de patiënt het bericht heeft geopend.
*/
CREATE TABLE MeldingEnTip (
    Id INT NOT NULL AUTO_INCREMENT
    ,PatientId INT NOT NULL
    ,Titel VARCHAR(100) NOT NULL
    ,Bericht VARCHAR(500) NOT NULL
    ,Type VARCHAR(50) NOT NULL -- Afspraakherinnering, Behandeladvies, Tip
    ,IsGelezen BIT NOT NULL DEFAULT 0
    ,IsActief BIT NOT NULL DEFAULT 1
    ,Opmerking VARCHAR(250) NULL
    ,DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
    ,DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
    ,PRIMARY KEY (Id)
    ,FOREIGN KEY (PatientId) REFERENCES Patient(Id) ON DELETE CASCADE
) ENGINE=InnoDB;

/*
  Auteur       : KadhimH
  Datum        : 2026-11-26
  Beschrijving : Tabel voor beoordelingen en feedback van patiënten na een
                 behandeling of afspraak.
  Opmerkingen  : Score loopt van 1 t/m 5.
*/
CREATE TABLE Beoordeling (
    Id INT NOT NULL AUTO_INCREMENT
    ,PatientId INT NOT NULL
    ,AfspraakId INT NULL
    ,Score TINYINT NOT NULL
    ,Feedback VARCHAR(500) NULL
    ,IsActief BIT NOT NULL DEFAULT 1
    ,Opmerking VARCHAR(250) NULL
    ,DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
    ,DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
    ,PRIMARY KEY (Id)
    ,FOREIGN KEY (PatientId) REFERENCES Patient(Id) ON DELETE CASCADE
    ,FOREIGN KEY (AfspraakId) REFERENCES Afspraak(Id) ON DELETE SET NULL
) ENGINE=InnoDB;

/*
  Auteur       : KadhimH
  Datum        : 2026-11-26
  Beschrijving : Tabel voor AVG-privacytoestemmingen en rechten van de patiënt.
  Opmerkingen  : Registreert akkoord voor gegevensverwerking en communicatie.
*/
CREATE TABLE AvgToestemming (
    Id INT NOT NULL AUTO_INCREMENT
    ,PatientId INT NOT NULL
    ,ToestemmingGegevensverwerking BIT NOT NULL DEFAULT 0
    ,ToestemmingCommunicatie BIT NOT NULL DEFAULT 0
    ,DatumAkkoord DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
    ,IsActief BIT NOT NULL DEFAULT 1
    ,Opmerking VARCHAR(250) NULL
    ,DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
    ,DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
    ,PRIMARY KEY (Id)
    ,FOREIGN KEY (PatientId) REFERENCES Patient(Id) ON DELETE CASCADE
) ENGINE=InnoDB;


/* ==========================================================================
   TESTDATA INVOEGEN (conform opdracht: 3 tandartsen, 2 mondhygiënisten,
   4 tandartsassistenten, praktijkmanager en patiënten)
   ========================================================================== */

INSERT INTO Gebruiker (Id, Voornaam, Achternaam, Email, Wachtwoord, Rol, IsActief, Opmerking) VALUES
(1, 'Dr. Peter', 'Jansen', 'p.jansen@smilepro.nl', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Tandarts', b'1', 'Tandarts 1 - Algemene tandheelkunde'),
(2, 'Dr. Sophie', 'van Dijk', 's.vandijk@smilepro.nl', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Tandarts', b'1', 'Tandarts 2 - Orthodontie'),
(3, 'Dr. Karim', 'Bennani', 'k.bennani@smilepro.nl', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Tandarts', b'1', 'Tandarts 3 - Endodontologie'),
(4, 'Sanne', 'de Groot', 's.degroot@smilepro.nl', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Mondhygienist', b'1', 'Mondhygiënist 1'),
(5, 'Lotte', 'Meijer', 'l.meijer@smilepro.nl', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Mondhygienist', b'1', 'Mondhygiënist 2'),
(6, 'Fatima', 'El Amrani', 'f.elamrani@smilepro.nl', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Tandartsassistent', b'1', 'Tandartsassistent 1'),
(7, 'Daan', 'Visser', 'd.visser@smilepro.nl', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Tandartsassistent', b'1', 'Tandartsassistent 2'),
(8, 'Esmee', 'Hendriks', 'e.hendriks@smilepro.nl', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Tandartsassistent', b'1', 'Tandartsassistent 3'),
(9, 'Nadia', 'Kaya', 'n.kaya@smilepro.nl', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Tandartsassistent', b'1', 'Tandartsassistent 4'),
(10, 'Mark', 'Vermeer', 'm.vermeer@smilepro.nl', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Praktijkmanager', b'1', 'Praktijkmanagement en dashboard'),
(11, 'Jan', 'de Vries', 'jan.devries@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Patient', b'1', 'Patiënt met portaalaccount'),
(12, 'Lisa', 'Bakker', 'lisa.bakker@outlook.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Patient', b'1', 'Patiënt met portaalaccount');

INSERT INTO Patient (Id, GebruikerId, Patientnummer, Voornaam, Achternaam, Geboortedatum, Geslacht, Telefoonnummer, Email, Adres, IsActief, Opmerking) VALUES
(1, 11, 'PAT-2026-001', 'Jan', 'de Vries', '1985-04-12', 'Man', '0612345678', 'jan.devries@gmail.com', 'Dorpsstraat 12, 3511 AA Utrecht', b'1', 'Vaste patiënt'),
(2, 12, 'PAT-2026-002', 'Lisa', 'Bakker', '1992-09-23', 'Vrouw', '0623456789', 'lisa.bakker@outlook.com', 'Kerklaan 45, 3581 HC Utrecht', b'1', 'Controle elk half jaar'),
(3, NULL, 'PAT-2026-003', 'Ahmed', 'El Idrissi', '1978-11-04', 'Man', '0634567890', 'ahmed.elidrissi@hotmail.com', 'Vredenburg 88, 3511 BD Utrecht', b'1', 'Nieuwe patiënt');

INSERT INTO Medewerker (Id, GebruikerId, Functie, Specialisatie, BigNummer, IsActief, Opmerking) VALUES
(1, 1, 'Tandarts', 'Algemene tandheelkunde', '19048271602', b'1', 'Behandelkamer 1'),
(2, 2, 'Tandarts', 'Orthodontie', '19051234802', b'1', 'Behandelkamer 2'),
(3, 3, 'Tandarts', 'Endodontologie (wortelkanaal)', '19059876502', b'1', 'Behandelkamer 3'),
(4, 4, 'Mondhygienist', 'Parodontologie', '29051938479', b'1', 'Preventiekamer 1'),
(5, 5, 'Mondhygienist', 'Mondhygiëne en preventie', '29054829179', b'1', 'Preventiekamer 2'),
(6, 6, 'Tandartsassistent', 'Balie en stoelassistentie', NULL, b'1', 'Assistent Dr. Jansen'),
(7, 7, 'Tandartsassistent', 'Orthodontie-assistentie', NULL, b'1', 'Assistent Dr. van Dijk'),
(8, 8, 'Tandartsassistent', 'Sterilisatie en chirurgie', NULL, b'1', 'Assistent Dr. Bennani'),
(9, 9, 'Tandartsassistent', 'Receptie en patiëntcontact', NULL, b'1', 'Balie en telefoon'),
(10, 10, 'Praktijkmanager', 'Praktijkvoering', NULL, b'1', 'Kantoor');

INSERT INTO MedischDossier (Id, PatientId, Allergieen, Medicatie, Tandstatus, ParodontaleStatus, Behandelplan, MedischeNotities, IsActief, Opmerking) VALUES
(1, 1, 'Penicilline', 'Geen', 'Element 16 composietvulling', 'PPS-score 1', 'Periodieke controle over 6 maanden', 'Geen verdere bijzonderheden', b'1', 'Bijgewerkt na controle'),
(2, 2, 'Geen bekend', 'Geen', 'Gaaf gebit, lichte scheefstand onderfront', 'PPS-score 1', 'Gebitsreiniging en orthodontie-consult', 'Gevoelige tandhalzen linksonder', b'1', 'Advies zachte tandenborstel'),
(3, 3, 'Latex', 'Bloeddrukverlagers', 'Element 36 diepe cariës', 'PPS-score 2', 'Wortelkanaalbehandeling element 36', 'Gebruik latexvrije handschoenen', b'1', 'Intake afgerond');

INSERT INTO Behandeling (Id, Code, Naam, Omschrijving, DuurMinuten, Tarief, IsActief, Opmerking) VALUES
(1, 'C002', 'Periodieke controle', 'Algemeen periodiek preventief onderzoek', 20, 26.75, b'1', 'Standaard halfjaarlijkse controle'),
(2, 'M03', 'Gebitsreiniging', 'Verwijderen van tandsteen en tandplak', 30, 68.50, b'1', 'Uitgevoerd door mondhygiënist'),
(3, 'V93', 'Vulling composiet', 'Drievlaksvulling met tandkleurig composiet', 45, 115.00, b'1', 'Inclusief verdoving'),
(4, 'F121', 'Orthodontie consult en beugelcontrole', 'Plaatsen en bijstellen van orthodontische apparatuur', 30, 89.50, b'1', 'Uitgevoerd door orthodontie-tandarts'),
(5, 'E13', 'Wortelkanaalbehandeling', 'Endodontische behandeling van een kies met drie kanalen', 60, 245.00, b'1', 'Inclusief röntgencontrole');

INSERT INTO BehandelaarBehandeling (Id, MedewerkerId, BehandelingId, IsActief, Opmerking) VALUES
(1, 1, 1, b'1', 'Dr. Jansen voert periodieke controles uit'),
(2, 1, 3, b'1', 'Dr. Jansen plaatst composietvullingen'),
(3, 2, 1, b'1', 'Dr. van Dijk voert controles uit'),
(4, 2, 4, b'1', 'Dr. van Dijk voert orthodontie uit'),
(5, 3, 1, b'1', 'Dr. Bennani voert controles uit'),
(6, 3, 3, b'1', 'Dr. Bennani plaatst vullingen'),
(7, 3, 5, b'1', 'Dr. Bennani voert wortelkanaalbehandelingen uit'),
(8, 4, 2, b'1', 'Sanne de Groot voert gebitsreinigingen uit'),
(9, 5, 2, b'1', 'Lotte Meijer voert gebitsreinigingen uit');

INSERT INTO Beschikbaarheid (Id, MedewerkerId, Datum, Starttijd, Eindtijd, IsBeschikbaar, IsActief, Opmerking) VALUES
(1, 1, '2026-11-26', '08:30:00', '17:00:00', b'1', b'1', 'Spreekuur Dr. Jansen'),
(2, 2, '2026-11-26', '09:00:00', '16:30:00', b'1', b'1', 'Orthodontie-spreekuur Dr. van Dijk'),
(3, 3, '2026-11-26', '08:30:00', '15:00:00', b'1', b'1', 'Endodontologie Dr. Bennani'),
(4, 4, '2026-11-26', '09:00:00', '16:30:00', b'1', b'1', 'Behandeldag mondhygiënist Sanne'),
(5, 5, '2026-11-27', '08:30:00', '12:30:00', b'1', b'1', 'Ochtenddienst mondhygiënist Lotte');

INSERT INTO Afspraak (Id, PatientId, MedewerkerId, BehandelingId, Datum, Starttijd, Eindtijd, Status, IsActief, Opmerking) VALUES
(1, 1, 1, 1, '2026-11-26', '09:00:00', '09:20:00', 'Geaccepteerd', b'1', 'Periodieke controle'),
(2, 2, 4, 2, '2026-11-26', '10:00:00', '10:30:00', 'Gepland', b'1', 'Gebitsreiniging'),
(3, 3, 3, 5, '2026-11-10', '14:00:00', '15:00:00', 'Afgerond', b'1', 'Wortelkanaalbehandeling element 36'),
(4, 2, 2, 4, '2026-12-03', '11:00:00', '11:30:00', 'Gepland', b'1', 'Orthodontie consult');

INSERT INTO Factuur (Id, PatientId, AfspraakId, Factuurnummer, Factuurdatum, Bedrag, Status, IsActief, Opmerking) VALUES
(1, 1, 1, 'F2026-001', '2026-11-01', 26.75, 'Betaald', b'1', 'Voldaan via iDEAL'),
(2, 2, 2, 'F2026-002', '2026-11-12', 68.50, 'Openstaand', b'1', 'Betalingstermijn 30 dagen'),
(3, 3, 3, 'F2026-003', '2026-10-05', 245.00, 'Vervallen', b'1', 'Eerste herinnering verstuurd');

INSERT INTO MeldingEnTip (Id, PatientId, Titel, Bericht, Type, IsGelezen, IsActief, Opmerking) VALUES
(1, 1, 'Afspraakherinnering', 'Uw periodieke controle staat gepland op 26-11-2026 om 09:00 uur.', 'Afspraakherinnering', b'0', b'1', 'Automatische melding'),
(2, 2, 'Mondzorgtip: Ragers gebruiken', 'Gebruik dagelijks interdentale ragers voor gezond tandvlees.', 'Tip', b'1', b'1', 'Advies van mondhygiënist'),
(3, 2, 'Nieuwe dienst: Orthodontie', 'Bij SmilePro kunt u nu ook terecht voor moderne beugelbehandelingen.', 'Behandeladvies', b'0', b'1', 'Informatiebericht');

INSERT INTO Beoordeling (Id, PatientId, AfspraakId, Score, Feedback, IsActief, Opmerking) VALUES
(1, 3, 3, 5, 'Zeer vriendelijk geholpen en pijnloze wortelkanaalbehandeling.', b'1', 'Geverifieerde review'),
(2, 1, 1, 4, 'Duidelijke uitleg van de tandarts, korte wachttijd.', b'1', 'Geverifieerde review');

INSERT INTO AvgToestemming (Id, PatientId, ToestemmingGegevensverwerking, ToestemmingCommunicatie, DatumAkkoord, IsActief, Opmerking) VALUES
(1, 1, b'1', b'1', '2026-01-15 10:30:00.000000', b'1', 'Digitaal akkoord bij registratie'),
(2, 2, b'1', b'1', '2026-02-20 14:15:00.000000', b'1', 'Digitaal akkoord bij registratie'),
(3, 3, b'1', b'0', '2026-11-01 09:05:00.000000', b'1', 'Alleen akkoord medische verwerking');


/* ==========================================================================
   STORED PROCEDURES (SPRINT 1 - OVERZICHTEN)
   ========================================================================== */

/*
  Auteur       : KadhimH
  Datum        : 2026-11-26
  Beschrijving : Stored Procedure voor het ophalen van het volledige
                 Agendaoverzicht (gekoppeld aan Patient, Medewerker,
                 Gebruiker en Behandeling).
*/
DROP PROCEDURE IF EXISTS sp_GetAgendaOverzicht;
DELIMITER $$
CREATE PROCEDURE sp_GetAgendaOverzicht()
BEGIN
    SELECT
        a.Id
        ,a.Datum
        ,a.Starttijd
        ,a.Eindtijd
        ,a.Status
        ,a.Opmerking
        ,p.Patientnummer
        ,p.Voornaam AS PatientVoornaam
        ,p.Achternaam AS PatientAchternaam
        ,p.Geboortedatum AS PatientGeboortedatum
        ,g.Voornaam AS BehandelaarVoornaam
        ,g.Achternaam AS BehandelaarAchternaam
        ,m.Functie AS BehandelaarFunctie
        ,b.Code AS BehandelingCode
        ,b.Naam AS BehandelingNaam
        ,b.DuurMinuten
    FROM Afspraak AS a
    INNER JOIN Patient AS p ON a.PatientId = p.Id
    INNER JOIN Medewerker AS m ON a.MedewerkerId = m.Id
    INNER JOIN Gebruiker AS g ON m.GebruikerId = g.Id
    INNER JOIN Behandeling AS b ON a.BehandelingId = b.Id
    WHERE a.IsActief = 1
    ORDER BY a.Datum ASC, a.Starttijd ASC;
END$$
DELIMITER ;

/*
  Auteur       : KadhimH
  Datum        : 2026-11-26
  Beschrijving : Stored Procedure voor het ophalen van de beschikbare
                 tijdsloten van behandelaren voor het Agendaoverzicht.
*/
DROP PROCEDURE IF EXISTS sp_GetBeschikbaarheid;
DELIMITER $$
CREATE PROCEDURE sp_GetBeschikbaarheid()
BEGIN
    SELECT
        bs.Id
        ,bs.Datum
        ,bs.Starttijd
        ,bs.Eindtijd
        ,bs.IsBeschikbaar
        ,bs.Opmerking
        ,g.Voornaam AS BehandelaarVoornaam
        ,g.Achternaam AS BehandelaarAchternaam
        ,m.Functie AS BehandelaarFunctie
    FROM Beschikbaarheid AS bs
    INNER JOIN Medewerker AS m ON bs.MedewerkerId = m.Id
    INNER JOIN Gebruiker AS g ON m.GebruikerId = g.Id
    WHERE bs.IsActief = 1
      AND bs.IsBeschikbaar = 1
    ORDER BY bs.Datum ASC, bs.Starttijd ASC;
END$$
DELIMITER ;

/*
  Auteur       : KadhimH
  Datum        : 2026-11-30
  Beschrijving : Stored Procedure voor het ophalen van het Dossieroverzicht
                 inclusief patiëntgegevens en de meest recente behandeling
                 en behandelaar.
*/
DROP PROCEDURE IF EXISTS sp_GetDossierOverzicht;
DELIMITER $$
CREATE PROCEDURE sp_GetDossierOverzicht()
BEGIN
    SELECT
        md.Id
        ,md.PatientId
        ,md.Allergieen
        ,md.Medicatie
        ,md.Tandstatus
        ,md.ParodontaleStatus
        ,md.Behandelplan
        ,md.MedischeNotities
        ,p.Patientnummer
        ,p.Voornaam AS PatientVoornaam
        ,p.Achternaam AS PatientAchternaam
        ,p.Geboortedatum AS PatientGeboortedatum
        ,(
            SELECT b.Naam
            FROM Afspraak AS a
            INNER JOIN Behandeling AS b ON a.BehandelingId = b.Id
            WHERE a.PatientId = p.Id AND a.IsActief = 1
            ORDER BY a.Datum DESC, a.Starttijd DESC
            LIMIT 1
        ) AS LaatsteBehandeling
        ,(
            SELECT a.Datum
            FROM Afspraak AS a
            WHERE a.PatientId = p.Id AND a.IsActief = 1
            ORDER BY a.Datum DESC, a.Starttijd DESC
            LIMIT 1
        ) AS LaatsteBehandelingDatum
        ,(
            SELECT CONCAT(g.Voornaam, ' ', g.Achternaam)
            FROM Afspraak AS a
            INNER JOIN Medewerker AS m ON a.MedewerkerId = m.Id
            INNER JOIN Gebruiker AS g ON m.GebruikerId = g.Id
            WHERE a.PatientId = p.Id AND a.IsActief = 1
            ORDER BY a.Datum DESC, a.Starttijd DESC
            LIMIT 1
        ) AS BehandelaarNaam
    FROM MedischDossier AS md
    INNER JOIN Patient AS p ON md.PatientId = p.Id
    WHERE md.IsActief = 1
    ORDER BY p.Patientnummer ASC;
END$$
DELIMITER ;

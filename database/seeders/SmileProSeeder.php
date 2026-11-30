<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SmileProSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $gebruikers = [
            ['Id' => 1, 'Voornaam' => 'Dr. Peter', 'Achternaam' => 'Jansen', 'Email' => 'p.jansen@smilepro.nl', 'Wachtwoord' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Rol' => 'Tandarts', 'IsActief' => 1, 'Opmerking' => 'Tandarts 1 - Algemene tandheelkunde'],
            ['Id' => 2, 'Voornaam' => 'Dr. Sophie', 'Achternaam' => 'van Dijk', 'Email' => 's.vandijk@smilepro.nl', 'Wachtwoord' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Rol' => 'Tandarts', 'IsActief' => 1, 'Opmerking' => 'Tandarts 2 - Orthodontie'],
            ['Id' => 3, 'Voornaam' => 'Dr. Karim', 'Achternaam' => 'Bennani', 'Email' => 'k.bennani@smilepro.nl', 'Wachtwoord' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Rol' => 'Tandarts', 'IsActief' => 1, 'Opmerking' => 'Tandarts 3 - Endodontologie'],
            ['Id' => 4, 'Voornaam' => 'Sanne', 'Achternaam' => 'de Groot', 'Email' => 's.degroot@smilepro.nl', 'Wachtwoord' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Rol' => 'Mondhygienist', 'IsActief' => 1, 'Opmerking' => 'Mondhygiënist 1'],
            ['Id' => 5, 'Voornaam' => 'Lotte', 'Achternaam' => 'Meijer', 'Email' => 'l.meijer@smilepro.nl', 'Wachtwoord' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Rol' => 'Mondhygienist', 'IsActief' => 1, 'Opmerking' => 'Mondhygiënist 2'],
            ['Id' => 6, 'Voornaam' => 'Fatima', 'Achternaam' => 'El Amrani', 'Email' => 'f.elamrani@smilepro.nl', 'Wachtwoord' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Rol' => 'Tandartsassistent', 'IsActief' => 1, 'Opmerking' => 'Tandartsassistent 1'],
            ['Id' => 7, 'Voornaam' => 'Daan', 'Achternaam' => 'Visser', 'Email' => 'd.visser@smilepro.nl', 'Wachtwoord' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Rol' => 'Tandartsassistent', 'IsActief' => 1, 'Opmerking' => 'Tandartsassistent 2'],
            ['Id' => 8, 'Voornaam' => 'Esmee', 'Achternaam' => 'Hendriks', 'Email' => 'e.hendriks@smilepro.nl', 'Wachtwoord' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Rol' => 'Tandartsassistent', 'IsActief' => 1, 'Opmerking' => 'Tandartsassistent 3'],
            ['Id' => 9, 'Voornaam' => 'Nadia', 'Achternaam' => 'Kaya', 'Email' => 'n.kaya@smilepro.nl', 'Wachtwoord' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Rol' => 'Tandartsassistent', 'IsActief' => 1, 'Opmerking' => 'Tandartsassistent 4'],
            ['Id' => 10, 'Voornaam' => 'Mark', 'Achternaam' => 'Vermeer', 'Email' => 'm.vermeer@smilepro.nl', 'Wachtwoord' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Rol' => 'Praktijkmanager', 'IsActief' => 1, 'Opmerking' => 'Praktijkmanagement en dashboard'],
            ['Id' => 11, 'Voornaam' => 'Jan', 'Achternaam' => 'de Vries', 'Email' => 'jan.devries@gmail.com', 'Wachtwoord' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Rol' => 'Patient', 'IsActief' => 1, 'Opmerking' => 'Patiënt met portaalaccount'],
            ['Id' => 12, 'Voornaam' => 'Lisa', 'Achternaam' => 'Bakker', 'Email' => 'lisa.bakker@outlook.com', 'Wachtwoord' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Rol' => 'Patient', 'IsActief' => 1, 'Opmerking' => 'Patiënt met portaalaccount'],
        ];

        DB::table('Gebruiker')->upsert($gebruikers, ['Id'], ['Voornaam', 'Achternaam', 'Email', 'Wachtwoord', 'Rol', 'IsActief', 'Opmerking']);

        foreach ($gebruikers as $g) {
            DB::table('users')->updateOrInsert(
                ['email' => $g['Email']],
                [
                    'name' => $g['Voornaam'] . ' ' . $g['Achternaam'],
                    'password' => $g['Wachtwoord'],
                    'email_verified_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            DB::table('users')->where('email', $g['Email'])->where('password', $g['Wachtwoord'])
                ->update(['practice_account_id' => $g['Id']]);
        }

        DB::table('Patient')->insertOrIgnore([
            ['Id' => 1, 'GebruikerId' => 11, 'Patientnummer' => 'PAT-2026-001', 'Voornaam' => 'Jan', 'Achternaam' => 'de Vries', 'Geboortedatum' => '1985-04-12', 'Geslacht' => 'Man', 'Telefoonnummer' => '0612345678', 'Email' => 'jan.devries@gmail.com', 'Adres' => 'Dorpsstraat 12, 3511 AA Utrecht', 'IsActief' => 1, 'Opmerking' => 'Vaste patiënt'],
            ['Id' => 2, 'GebruikerId' => 12, 'Patientnummer' => 'PAT-2026-002', 'Voornaam' => 'Lisa', 'Achternaam' => 'Bakker', 'Geboortedatum' => '1992-09-23', 'Geslacht' => 'Vrouw', 'Telefoonnummer' => '0623456789', 'Email' => 'lisa.bakker@outlook.com', 'Adres' => 'Kerklaan 45, 3581 HC Utrecht', 'IsActief' => 1, 'Opmerking' => 'Controle elk half jaar'],
            ['Id' => 3, 'GebruikerId' => null, 'Patientnummer' => 'PAT-2026-003', 'Voornaam' => 'Ahmed', 'Achternaam' => 'El Idrissi', 'Geboortedatum' => '1978-11-04', 'Geslacht' => 'Man', 'Telefoonnummer' => '0634567890', 'Email' => 'ahmed.elidrissi@hotmail.com', 'Adres' => 'Vredenburg 88, 3511 BD Utrecht', 'IsActief' => 1, 'Opmerking' => 'Nieuwe patiënt'],
        ]);

        DB::table('Medewerker')->insertOrIgnore([
            ['Id' => 1, 'GebruikerId' => 1, 'Functie' => 'Tandarts', 'Specialisatie' => 'Algemene tandheelkunde', 'BigNummer' => '19048271602', 'IsActief' => 1, 'Opmerking' => 'Behandelkamer 1'],
            ['Id' => 2, 'GebruikerId' => 2, 'Functie' => 'Tandarts', 'Specialisatie' => 'Orthodontie', 'BigNummer' => '19051234802', 'IsActief' => 1, 'Opmerking' => 'Behandelkamer 2'],
            ['Id' => 3, 'GebruikerId' => 3, 'Functie' => 'Tandarts', 'Specialisatie' => 'Endodontologie (wortelkanaal)', 'BigNummer' => '19059876502', 'IsActief' => 1, 'Opmerking' => 'Behandelkamer 3'],
            ['Id' => 4, 'GebruikerId' => 4, 'Functie' => 'Mondhygienist', 'Specialisatie' => 'Parodontologie', 'BigNummer' => '29051938479', 'IsActief' => 1, 'Opmerking' => 'Preventiekamer 1'],
            ['Id' => 5, 'GebruikerId' => 5, 'Functie' => 'Mondhygienist', 'Specialisatie' => 'Mondhygiëne en preventie', 'BigNummer' => '29054829179', 'IsActief' => 1, 'Opmerking' => 'Preventiekamer 2'],
            ['Id' => 6, 'GebruikerId' => 6, 'Functie' => 'Tandartsassistent', 'Specialisatie' => 'Balie en stoelassistentie', 'BigNummer' => null, 'IsActief' => 1, 'Opmerking' => 'Assistent Dr. Jansen'],
            ['Id' => 7, 'GebruikerId' => 7, 'Functie' => 'Tandartsassistent', 'Specialisatie' => 'Orthodontie-assistentie', 'BigNummer' => null, 'IsActief' => 1, 'Opmerking' => 'Assistent Dr. van Dijk'],
            ['Id' => 8, 'GebruikerId' => 8, 'Functie' => 'Tandartsassistent', 'Specialisatie' => 'Sterilisatie en chirurgie', 'BigNummer' => null, 'IsActief' => 1, 'Opmerking' => 'Assistent Dr. Bennani'],
            ['Id' => 9, 'GebruikerId' => 9, 'Functie' => 'Tandartsassistent', 'Specialisatie' => 'Receptie en patiëntcontact', 'BigNummer' => null, 'IsActief' => 1, 'Opmerking' => 'Balie en telefoon'],
            ['Id' => 10, 'GebruikerId' => 10, 'Functie' => 'Praktijkmanager', 'Specialisatie' => 'Praktijkvoering', 'BigNummer' => null, 'IsActief' => 1, 'Opmerking' => 'Kantoor'],
        ]);

        DB::table('MedischDossier')->insertOrIgnore([
            ['Id' => 1, 'PatientId' => 1, 'Allergieen' => 'Penicilline', 'Medicatie' => 'Geen', 'Tandstatus' => 'Element 16 composietvulling', 'ParodontaleStatus' => 'PPS-score 1', 'Behandelplan' => 'Periodieke controle over 6 maanden', 'MedischeNotities' => 'Geen verdere bijzonderheden', 'IsActief' => 1, 'Opmerking' => 'Bijgewerkt na controle'],
            ['Id' => 2, 'PatientId' => 2, 'Allergieen' => 'Geen bekend', 'Medicatie' => 'Geen', 'Tandstatus' => 'Gaaf gebit, lichte scheefstand onderfront', 'ParodontaleStatus' => 'PPS-score 1', 'Behandelplan' => 'Gebitsreiniging en orthodontie-consult', 'MedischeNotities' => 'Gevoelige tandhalzen linksonder', 'IsActief' => 1, 'Opmerking' => 'Advies zachte tandenborstel'],
            ['Id' => 3, 'PatientId' => 3, 'Allergieen' => 'Latex', 'Medicatie' => 'Bloeddrukverlagers', 'Tandstatus' => 'Element 36 diepe cariës', 'ParodontaleStatus' => 'PPS-score 2', 'Behandelplan' => 'Wortelkanaalbehandeling element 36', 'MedischeNotities' => 'Gebruik latexvrije handschoenen', 'IsActief' => 1, 'Opmerking' => 'Intake afgerond'],
        ]);

        DB::table('Behandeling')->insertOrIgnore([
            ['Id' => 1, 'Code' => 'C002', 'Naam' => 'Periodieke controle', 'Omschrijving' => 'Algemeen periodiek preventief onderzoek', 'DuurMinuten' => 20, 'Tarief' => 26.75, 'IsActief' => 1, 'Opmerking' => 'Standaard halfjaarlijkse controle'],
            ['Id' => 2, 'Code' => 'M03', 'Naam' => 'Gebitsreiniging', 'Omschrijving' => 'Verwijderen van tandsteen en tandplak', 'DuurMinuten' => 30, 'Tarief' => 68.50, 'IsActief' => 1, 'Opmerking' => 'Uitgevoerd door mondhygiënist'],
            ['Id' => 3, 'Code' => 'V93', 'Naam' => 'Vulling composiet', 'Omschrijving' => 'Drievlaksvulling met tandkleurig composiet', 'DuurMinuten' => 45, 'Tarief' => 115.00, 'IsActief' => 1, 'Opmerking' => 'Inclusief verdoving'],
            ['Id' => 4, 'Code' => 'F121', 'Naam' => 'Orthodontie consult en beugelcontrole', 'Omschrijving' => 'Plaatsen en bijstellen van orthodontische apparatuur', 'DuurMinuten' => 30, 'Tarief' => 89.50, 'IsActief' => 1, 'Opmerking' => 'Uitgevoerd door orthodontie-tandarts'],
            ['Id' => 5, 'Code' => 'E13', 'Naam' => 'Wortelkanaalbehandeling', 'Omschrijving' => 'Endodontische behandeling van een kies met drie kanalen', 'DuurMinuten' => 60, 'Tarief' => 245.00, 'IsActief' => 1, 'Opmerking' => 'Inclusief röntgencontrole'],
        ]);

        DB::table('BehandelaarBehandeling')->insertOrIgnore([
            ['Id' => 1, 'MedewerkerId' => 1, 'BehandelingId' => 1, 'IsActief' => 1, 'Opmerking' => 'Dr. Jansen voert periodieke controles uit'],
            ['Id' => 2, 'MedewerkerId' => 1, 'BehandelingId' => 3, 'IsActief' => 1, 'Opmerking' => 'Dr. Jansen plaatst composietvullingen'],
            ['Id' => 3, 'MedewerkerId' => 2, 'BehandelingId' => 1, 'IsActief' => 1, 'Opmerking' => 'Dr. van Dijk voert controles uit'],
            ['Id' => 4, 'MedewerkerId' => 2, 'BehandelingId' => 4, 'IsActief' => 1, 'Opmerking' => 'Dr. van Dijk voert orthodontie uit'],
            ['Id' => 5, 'MedewerkerId' => 3, 'BehandelingId' => 1, 'IsActief' => 1, 'Opmerking' => 'Dr. Bennani voert controles uit'],
            ['Id' => 6, 'MedewerkerId' => 3, 'BehandelingId' => 3, 'IsActief' => 1, 'Opmerking' => 'Dr. Bennani plaatst vullingen'],
            ['Id' => 7, 'MedewerkerId' => 3, 'BehandelingId' => 5, 'IsActief' => 1, 'Opmerking' => 'Dr. Bennani voert wortelkanaalbehandelingen uit'],
            ['Id' => 8, 'MedewerkerId' => 4, 'BehandelingId' => 2, 'IsActief' => 1, 'Opmerking' => 'Sanne de Groot voert gebitsreinigingen uit'],
            ['Id' => 9, 'MedewerkerId' => 5, 'BehandelingId' => 2, 'IsActief' => 1, 'Opmerking' => 'Lotte Meijer voert gebitsreinigingen uit'],
        ]);

        DB::table('Beschikbaarheid')->insertOrIgnore([
            ['Id' => 1, 'MedewerkerId' => 1, 'Datum' => '2026-11-26', 'Starttijd' => '08:30:00', 'Eindtijd' => '17:00:00', 'IsBeschikbaar' => 1, 'IsActief' => 1, 'Opmerking' => 'Spreekuur Dr. Jansen'],
            ['Id' => 2, 'MedewerkerId' => 2, 'Datum' => '2026-11-26', 'Starttijd' => '09:00:00', 'Eindtijd' => '16:30:00', 'IsBeschikbaar' => 1, 'IsActief' => 1, 'Opmerking' => 'Orthodontie-spreekuur Dr. van Dijk'],
            ['Id' => 3, 'MedewerkerId' => 3, 'Datum' => '2026-11-26', 'Starttijd' => '08:30:00', 'Eindtijd' => '15:00:00', 'IsBeschikbaar' => 1, 'IsActief' => 1, 'Opmerking' => 'Endodontologie Dr. Bennani'],
            ['Id' => 4, 'MedewerkerId' => 4, 'Datum' => '2026-11-26', 'Starttijd' => '09:00:00', 'Eindtijd' => '16:30:00', 'IsBeschikbaar' => 1, 'IsActief' => 1, 'Opmerking' => 'Behandeldag mondhygiënist Sanne'],
            ['Id' => 5, 'MedewerkerId' => 5, 'Datum' => '2026-11-27', 'Starttijd' => '08:30:00', 'Eindtijd' => '12:30:00', 'IsBeschikbaar' => 1, 'IsActief' => 1, 'Opmerking' => 'Ochtenddienst mondhygiënist Lotte'],
        ]);

        DB::table('Afspraak')->insertOrIgnore([
            ['Id' => 1, 'PatientId' => 1, 'MedewerkerId' => 1, 'BehandelingId' => 1, 'Datum' => '2026-11-26', 'Starttijd' => '09:00:00', 'Eindtijd' => '09:20:00', 'Status' => 'Geaccepteerd', 'IsActief' => 1, 'Opmerking' => 'Periodieke controle'],
            ['Id' => 2, 'PatientId' => 2, 'MedewerkerId' => 4, 'BehandelingId' => 2, 'Datum' => '2026-11-26', 'Starttijd' => '10:00:00', 'Eindtijd' => '10:30:00', 'Status' => 'Gepland', 'IsActief' => 1, 'Opmerking' => 'Gebitsreiniging'],
            ['Id' => 3, 'PatientId' => 3, 'MedewerkerId' => 3, 'BehandelingId' => 5, 'Datum' => '2026-11-10', 'Starttijd' => '14:00:00', 'Eindtijd' => '15:00:00', 'Status' => 'Afgerond', 'IsActief' => 1, 'Opmerking' => 'Wortelkanaalbehandeling element 36'],
            ['Id' => 4, 'PatientId' => 2, 'MedewerkerId' => 2, 'BehandelingId' => 4, 'Datum' => '2026-12-03', 'Starttijd' => '11:00:00', 'Eindtijd' => '11:30:00', 'Status' => 'Gepland', 'IsActief' => 1, 'Opmerking' => 'Orthodontie consult'],
        ]);

        DB::table('Factuur')->insertOrIgnore([
            ['Id' => 1, 'PatientId' => 1, 'AfspraakId' => 1, 'Factuurnummer' => 'F2026-001', 'Factuurdatum' => '2026-11-01', 'Bedrag' => 26.75, 'Status' => 'Betaald', 'IsActief' => 1, 'Opmerking' => 'Voldaan via iDEAL'],
            ['Id' => 2, 'PatientId' => 2, 'AfspraakId' => 2, 'Factuurnummer' => 'F2026-002', 'Factuurdatum' => '2026-11-12', 'Bedrag' => 68.50, 'Status' => 'Openstaand', 'IsActief' => 1, 'Opmerking' => 'Betalingstermijn 30 dagen'],
            ['Id' => 3, 'PatientId' => 3, 'AfspraakId' => 3, 'Factuurnummer' => 'F2026-003', 'Factuurdatum' => '2026-10-05', 'Bedrag' => 245.00, 'Status' => 'Vervallen', 'IsActief' => 1, 'Opmerking' => 'Eerste herinnering verstuurd'],
        ]);

        DB::table('MeldingEnTip')->insertOrIgnore([
            ['Id' => 1, 'PatientId' => 1, 'Titel' => 'Afspraakherinnering', 'Bericht' => 'Uw periodieke controle staat gepland op 26-11-2026 om 09:00 uur.', 'Type' => 'Afspraakherinnering', 'IsGelezen' => 0, 'IsActief' => 1, 'Opmerking' => 'Automatische melding'],
            ['Id' => 2, 'PatientId' => 2, 'Titel' => 'Mondzorgtip: Ragers gebruiken', 'Bericht' => 'Gebruik dagelijks interdentale ragers voor gezond tandvlees.', 'Type' => 'Tip', 'IsGelezen' => 1, 'IsActief' => 1, 'Opmerking' => 'Advies van mondhygiënist'],
            ['Id' => 3, 'PatientId' => 2, 'Titel' => 'Nieuwe dienst: Orthodontie', 'Bericht' => 'Bij SmilePro kunt u nu ook terecht voor moderne beugelbehandelingen.', 'Type' => 'Behandeladvies', 'IsGelezen' => 0, 'IsActief' => 1, 'Opmerking' => 'Informatiebericht'],
        ]);

        DB::table('Beoordeling')->insertOrIgnore([
            ['Id' => 1, 'PatientId' => 3, 'AfspraakId' => 3, 'Score' => 5, 'Feedback' => 'Zeer vriendelijk geholpen en pijnloze wortelkanaalbehandeling.', 'IsActief' => 1, 'Opmerking' => 'Geverifieerde review'],
            ['Id' => 2, 'PatientId' => 1, 'AfspraakId' => 1, 'Score' => 4, 'Feedback' => 'Duidelijke uitleg van de tandarts, korte wachttijd.', 'IsActief' => 1, 'Opmerking' => 'Geverifieerde review'],
        ]);

        DB::table('AvgToestemming')->insertOrIgnore([
            ['Id' => 1, 'PatientId' => 1, 'ToestemmingGegevensverwerking' => 1, 'ToestemmingCommunicatie' => 1, 'DatumAkkoord' => '2026-01-15 10:30:00', 'IsActief' => 1, 'Opmerking' => 'Digitaal akkoord bij registratie'],
            ['Id' => 2, 'PatientId' => 2, 'ToestemmingGegevensverwerking' => 1, 'ToestemmingCommunicatie' => 1, 'DatumAkkoord' => '2026-02-20 14:15:00', 'IsActief' => 1, 'Opmerking' => 'Digitaal akkoord bij registratie'],
            ['Id' => 3, 'PatientId' => 3, 'ToestemmingGegevensverwerking' => 1, 'ToestemmingCommunicatie' => 0, 'DatumAkkoord' => '2026-11-01 09:05:00', 'IsActief' => 1, 'Opmerking' => 'Alleen akkoord medische verwerking'],
        ]);
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $this->down();

        Schema::create('Gebruiker', function (Blueprint $table) {
            $table->integer('Id')->autoIncrement();
            $table->string('Voornaam', 100);
            $table->string('Achternaam', 100);
            $table->string('Email', 100)->unique();
            $table->string('Wachtwoord', 255);
            $table->string('Rol', 50);
            $table->boolean('IsActief')->default(true);
            $table->string('Opmerking', 250)->nullable();
            $table->dateTime('DatumAangemaakt', 6)->useCurrent();
            $table->dateTime('DatumGewijzigd', 6)->useCurrent()->useCurrentOnUpdate();
        });

        Schema::create('Patient', function (Blueprint $table) {
            $table->integer('Id')->autoIncrement();
            $table->integer('GebruikerId')->nullable();
            $table->string('Patientnummer', 50)->unique();
            $table->string('Voornaam', 100);
            $table->string('Achternaam', 100);
            $table->date('Geboortedatum');
            $table->string('Geslacht', 20)->nullable();
            $table->string('Telefoonnummer', 20);
            $table->string('Email', 100)->nullable();
            $table->string('Adres', 200)->nullable();
            $table->boolean('IsActief')->default(true);
            $table->string('Opmerking', 250)->nullable();
            $table->dateTime('DatumAangemaakt', 6)->useCurrent();
            $table->dateTime('DatumGewijzigd', 6)->useCurrent()->useCurrentOnUpdate();

            $table->foreign('GebruikerId')->references('Id')->on('Gebruiker')->nullOnDelete();
        });

        Schema::create('Medewerker', function (Blueprint $table) {
            $table->integer('Id')->autoIncrement();
            $table->integer('GebruikerId');
            $table->string('Functie', 50);
            $table->string('Specialisatie', 100)->nullable();
            $table->string('BigNummer', 50)->nullable();
            $table->boolean('IsActief')->default(true);
            $table->string('Opmerking', 250)->nullable();
            $table->dateTime('DatumAangemaakt', 6)->useCurrent();
            $table->dateTime('DatumGewijzigd', 6)->useCurrent()->useCurrentOnUpdate();

            $table->foreign('GebruikerId')->references('Id')->on('Gebruiker')->cascadeOnDelete();
        });

        Schema::create('MedischDossier', function (Blueprint $table) {
            $table->integer('Id')->autoIncrement();
            $table->integer('PatientId');
            $table->string('Allergieen', 255)->nullable();
            $table->string('Medicatie', 255)->nullable();
            $table->string('Tandstatus', 255)->nullable();
            $table->string('ParodontaleStatus', 255)->nullable();
            $table->string('Behandelplan', 500)->nullable();
            $table->string('MedischeNotities', 500)->nullable();
            $table->boolean('IsActief')->default(true);
            $table->string('Opmerking', 250)->nullable();
            $table->dateTime('DatumAangemaakt', 6)->useCurrent();
            $table->dateTime('DatumGewijzigd', 6)->useCurrent()->useCurrentOnUpdate();

            $table->foreign('PatientId')->references('Id')->on('Patient')->cascadeOnDelete();
        });

        Schema::create('Behandeling', function (Blueprint $table) {
            $table->integer('Id')->autoIncrement();
            $table->string('Code', 20)->unique();
            $table->string('Naam', 100);
            $table->string('Omschrijving', 255)->nullable();
            $table->integer('DuurMinuten');
            $table->decimal('Tarief', 6, 2);
            $table->boolean('IsActief')->default(true);
            $table->string('Opmerking', 250)->nullable();
            $table->dateTime('DatumAangemaakt', 6)->useCurrent();
            $table->dateTime('DatumGewijzigd', 6)->useCurrent()->useCurrentOnUpdate();
        });

        Schema::create('BehandelaarBehandeling', function (Blueprint $table) {
            $table->integer('Id')->autoIncrement();
            $table->integer('MedewerkerId');
            $table->integer('BehandelingId');
            $table->boolean('IsActief')->default(true);
            $table->string('Opmerking', 250)->nullable();
            $table->dateTime('DatumAangemaakt', 6)->useCurrent();
            $table->dateTime('DatumGewijzigd', 6)->useCurrent()->useCurrentOnUpdate();

            $table->unique(['MedewerkerId', 'BehandelingId'], 'UQ_Medewerker_Behandeling');
            $table->foreign('MedewerkerId')->references('Id')->on('Medewerker')->cascadeOnDelete();
            $table->foreign('BehandelingId')->references('Id')->on('Behandeling')->cascadeOnDelete();
        });

        Schema::create('Beschikbaarheid', function (Blueprint $table) {
            $table->integer('Id')->autoIncrement();
            $table->integer('MedewerkerId');
            $table->date('Datum');
            $table->time('Starttijd');
            $table->time('Eindtijd');
            $table->boolean('IsBeschikbaar')->default(true);
            $table->boolean('IsActief')->default(true);
            $table->string('Opmerking', 250)->nullable();
            $table->dateTime('DatumAangemaakt', 6)->useCurrent();
            $table->dateTime('DatumGewijzigd', 6)->useCurrent()->useCurrentOnUpdate();

            $table->foreign('MedewerkerId')->references('Id')->on('Medewerker')->cascadeOnDelete();
        });

        Schema::create('Afspraak', function (Blueprint $table) {
            $table->integer('Id')->autoIncrement();
            $table->integer('PatientId');
            $table->integer('MedewerkerId');
            $table->integer('BehandelingId');
            $table->date('Datum');
            $table->time('Starttijd');
            $table->time('Eindtijd');
            $table->string('Status', 50)->default('Gepland');
            $table->boolean('IsActief')->default(true);
            $table->string('Opmerking', 250)->nullable();
            $table->dateTime('DatumAangemaakt', 6)->useCurrent();
            $table->dateTime('DatumGewijzigd', 6)->useCurrent()->useCurrentOnUpdate();

            $table->foreign('PatientId')->references('Id')->on('Patient')->cascadeOnDelete();
            $table->foreign('MedewerkerId')->references('Id')->on('Medewerker');
            $table->foreign('BehandelingId')->references('Id')->on('Behandeling');
        });

        Schema::create('Factuur', function (Blueprint $table) {
            $table->integer('Id')->autoIncrement();
            $table->integer('PatientId');
            $table->integer('AfspraakId')->nullable();
            $table->string('Factuurnummer', 50)->unique();
            $table->date('Factuurdatum');
            $table->decimal('Bedrag', 6, 2);
            $table->string('Status', 50)->default('Openstaand');
            $table->boolean('IsActief')->default(true);
            $table->string('Opmerking', 250)->nullable();
            $table->dateTime('DatumAangemaakt', 6)->useCurrent();
            $table->dateTime('DatumGewijzigd', 6)->useCurrent()->useCurrentOnUpdate();

            $table->foreign('PatientId')->references('Id')->on('Patient')->cascadeOnDelete();
            $table->foreign('AfspraakId')->references('Id')->on('Afspraak')->nullOnDelete();
        });

        Schema::create('MeldingEnTip', function (Blueprint $table) {
            $table->integer('Id')->autoIncrement();
            $table->integer('PatientId');
            $table->string('Titel', 100);
            $table->string('Bericht', 500);
            $table->string('Type', 50);
            $table->boolean('IsGelezen')->default(false);
            $table->boolean('IsActief')->default(true);
            $table->string('Opmerking', 250)->nullable();
            $table->dateTime('DatumAangemaakt', 6)->useCurrent();
            $table->dateTime('DatumGewijzigd', 6)->useCurrent()->useCurrentOnUpdate();

            $table->foreign('PatientId')->references('Id')->on('Patient')->cascadeOnDelete();
        });

        Schema::create('Beoordeling', function (Blueprint $table) {
            $table->integer('Id')->autoIncrement();
            $table->integer('PatientId');
            $table->integer('AfspraakId')->nullable();
            $table->tinyInteger('Score');
            $table->string('Feedback', 500)->nullable();
            $table->boolean('IsActief')->default(true);
            $table->string('Opmerking', 250)->nullable();
            $table->dateTime('DatumAangemaakt', 6)->useCurrent();
            $table->dateTime('DatumGewijzigd', 6)->useCurrent()->useCurrentOnUpdate();

            $table->foreign('PatientId')->references('Id')->on('Patient')->cascadeOnDelete();
            $table->foreign('AfspraakId')->references('Id')->on('Afspraak')->nullOnDelete();
        });

        Schema::create('AvgToestemming', function (Blueprint $table) {
            $table->integer('Id')->autoIncrement();
            $table->integer('PatientId');
            $table->boolean('ToestemmingGegevensverwerking')->default(false);
            $table->boolean('ToestemmingCommunicatie')->default(false);
            $table->dateTime('DatumAkkoord', 6)->useCurrent();
            $table->boolean('IsActief')->default(true);
            $table->string('Opmerking', 250)->nullable();
            $table->dateTime('DatumAangemaakt', 6)->useCurrent();
            $table->dateTime('DatumGewijzigd', 6)->useCurrent()->useCurrentOnUpdate();

            $table->foreign('PatientId')->references('Id')->on('Patient')->cascadeOnDelete();
        });

        if (DB::getDriverName() === 'mysql') {
            DB::unprepared('DROP PROCEDURE IF EXISTS sp_GetAgendaOverzicht');
            DB::unprepared('
                CREATE PROCEDURE sp_GetAgendaOverzicht()
                BEGIN
                    SELECT
                        a.Id,
                        a.Datum,
                        a.Starttijd,
                        a.Eindtijd,
                        a.Status,
                        a.Opmerking,
                        p.Patientnummer,
                        p.Voornaam AS PatientVoornaam,
                        p.Achternaam AS PatientAchternaam,
                        p.Geboortedatum AS PatientGeboortedatum,
                        g.Voornaam AS BehandelaarVoornaam,
                        g.Achternaam AS BehandelaarAchternaam,
                        m.Functie AS BehandelaarFunctie,
                        b.Code AS BehandelingCode,
                        b.Naam AS BehandelingNaam,
                        b.DuurMinuten
                    FROM Afspraak AS a
                    INNER JOIN Patient AS p ON a.PatientId = p.Id
                    INNER JOIN Medewerker AS m ON a.MedewerkerId = m.Id
                    INNER JOIN Gebruiker AS g ON m.GebruikerId = g.Id
                    INNER JOIN Behandeling AS b ON a.BehandelingId = b.Id
                    WHERE a.IsActief = 1
                    ORDER BY a.Datum ASC, a.Starttijd ASC;
                END
            ');

            DB::unprepared('DROP PROCEDURE IF EXISTS sp_GetBeschikbaarheid');
            DB::unprepared('
                CREATE PROCEDURE sp_GetBeschikbaarheid()
                BEGIN
                    SELECT
                        bs.Id,
                        bs.Datum,
                        bs.Starttijd,
                        bs.Eindtijd,
                        bs.IsBeschikbaar,
                        bs.Opmerking,
                        g.Voornaam AS BehandelaarVoornaam,
                        g.Achternaam AS BehandelaarAchternaam,
                        m.Functie AS BehandelaarFunctie
                    FROM Beschikbaarheid AS bs
                    INNER JOIN Medewerker AS m ON bs.MedewerkerId = m.Id
                    INNER JOIN Gebruiker AS g ON m.GebruikerId = g.Id
                    WHERE bs.IsActief = 1
                      AND bs.IsBeschikbaar = 1
                    ORDER BY bs.Datum ASC, bs.Starttijd ASC;
                END
            ');

            DB::unprepared('DROP PROCEDURE IF EXISTS sp_GetDossierOverzicht');
            DB::unprepared("
                CREATE PROCEDURE sp_GetDossierOverzicht()
                BEGIN
                    SELECT
                        md.Id,
                        md.PatientId,
                        md.Allergieen,
                        md.Medicatie,
                        md.Tandstatus,
                        md.ParodontaleStatus,
                        md.Behandelplan,
                        md.MedischeNotities,
                        p.Patientnummer,
                        p.Voornaam AS PatientVoornaam,
                        p.Achternaam AS PatientAchternaam,
                        p.Geboortedatum AS PatientGeboortedatum,
                        (
                            SELECT b.Naam
                            FROM Afspraak AS a
                            INNER JOIN Behandeling AS b ON a.BehandelingId = b.Id
                            WHERE a.PatientId = p.Id AND a.IsActief = 1
                            ORDER BY a.Datum DESC, a.Starttijd DESC
                            LIMIT 1
                        ) AS LaatsteBehandeling,
                        (
                            SELECT a.Datum
                            FROM Afspraak AS a
                            WHERE a.PatientId = p.Id AND a.IsActief = 1
                            ORDER BY a.Datum DESC, a.Starttijd DESC
                            LIMIT 1
                        ) AS LaatsteBehandelingDatum,
                        (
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
                END
            ");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('AvgToestemming');
        Schema::dropIfExists('Beoordeling');
        Schema::dropIfExists('MeldingEnTip');
        Schema::dropIfExists('Factuur');
        Schema::dropIfExists('Afspraak');
        Schema::dropIfExists('Beschikbaarheid');
        Schema::dropIfExists('BehandelaarBehandeling');
        Schema::dropIfExists('Behandeling');
        Schema::dropIfExists('MedischDossier');
        Schema::dropIfExists('Medewerker');
        Schema::dropIfExists('Patient');
        Schema::dropIfExists('Gebruiker');
    }
};

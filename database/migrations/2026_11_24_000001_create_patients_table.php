<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel Patient volgens de databasespecificatie (SmilePro_Databasespecificatie.docx, tabel 2).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gebruiker_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('patientnummer', 50)->unique();
            $table->string('voornaam', 100);
            $table->string('achternaam', 100);
            $table->date('geboortedatum');
            $table->string('geslacht', 20)->nullable();
            $table->string('telefoonnummer', 20);
            $table->string('email', 100)->nullable();
            $table->string('adres', 200)->nullable();
            $table->boolean('is_actief')->default(true);
            $table->string('opmerking', 250)->nullable();
            $table->dateTime('datum_aangemaakt', 6)->useCurrent();
            $table->dateTime('datum_gewijzigd', 6)->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};

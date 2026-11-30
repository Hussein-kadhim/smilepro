<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel MeldingEnTip volgens de databasespecificatie (tabel 9).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('melding_en_tips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->string('titel', 100);
            $table->string('bericht', 500);
            $table->string('type', 50); // Afspraakherinnering, Behandeladvies of Tip
            $table->boolean('is_gelezen')->default(false);
            $table->boolean('is_actief')->default(true);
            $table->string('opmerking', 250)->nullable();
            $table->dateTime('datum_aangemaakt', 6)->useCurrent();
            $table->dateTime('datum_gewijzigd', 6)->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('melding_en_tips');
    }
};

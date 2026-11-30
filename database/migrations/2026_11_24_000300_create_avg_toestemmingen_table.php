<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel AvgToestemming volgens de databasespecificatie (tabel 11).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('avg_toestemmingen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->boolean('toestemming_gegevensverwerking'); // akkoord met verwerking medische gegevens
            $table->boolean('toestemming_communicatie'); // akkoord met herinneringen en berichten
            $table->dateTime('datum_akkoord', 6);
            $table->boolean('is_actief')->default(true);
            $table->string('opmerking', 250)->nullable();
            $table->dateTime('datum_aangemaakt', 6)->useCurrent();
            $table->dateTime('datum_gewijzigd', 6)->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('avg_toestemmingen');
    }
};

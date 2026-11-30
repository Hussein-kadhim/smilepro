<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel Beoordeling volgens de databasespecificatie (tabel 10).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('beoordelingen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            // Verwijst naar Afspraak. De foreign key volgt zodra de tabel afspraken in de repo staat.
            $table->unsignedBigInteger('afspraak_id')->nullable();
            $table->unsignedTinyInteger('score'); // 1 t/m 5
            $table->string('feedback', 500)->nullable();
            $table->boolean('is_actief')->default(true);
            $table->string('opmerking', 250)->nullable();
            $table->dateTime('datum_aangemaakt', 6)->useCurrent();
            $table->dateTime('datum_gewijzigd', 6)->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('beoordelingen');
    }
};

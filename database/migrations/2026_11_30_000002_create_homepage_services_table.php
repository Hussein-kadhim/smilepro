<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('homepage_services', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
        });

        DB::table('homepage_services')->insert([
            ['title' => 'Controle', 'description' => 'De tandarts controleert je gebit en tandvlees. Zo kun je eventuele problemen vroeg aanpakken.'],
            ['title' => 'Mondhygiëne', 'description' => 'De mondhygiënist helpt je met gebitsreiniging en advies voor de dagelijkse verzorging van je gebit.'],
            ['title' => 'Behandelingen', 'description' => 'Als er iets aan je gebit moet gebeuren, bespreekt de tandarts welke behandeling bij je past.'],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('homepage_services');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedInteger('practice_account_id')->nullable()->unique();
        });

        DB::table('Gebruiker')->where('IsActief', true)->orderBy('Id')->each(function ($account) {
            DB::table('users')->where('email', $account->Email)
                ->whereNotNull('email_verified_at')
                ->where('password', $account->Wachtwoord)
                ->update(['practice_account_id' => $account->Id]);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['practice_account_id']);
            $table->dropColumn('practice_account_id');
        });
    }
};

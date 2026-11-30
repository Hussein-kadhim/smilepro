<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GebruikerModel extends Model
{
    protected $table = 'Gebruiker';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    /**
     * Zoek een actieve gebruiker op e-mailadres.
     */
    public function findByEmail(string $email): ?object
    {
        return DB::table($this->table)
            ->select('Id', 'Voornaam', 'Achternaam', 'Email', 'Wachtwoord', 'Rol', 'IsActief', 'Opmerking')
            ->where('Email', trim($email))
            ->where('IsActief', 1)
            ->first();
    }
}

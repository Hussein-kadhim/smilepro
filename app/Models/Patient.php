<?php

namespace App\Models;

use Database\Factories\PatientFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Een patiënt van de praktijk. Kan gekoppeld zijn aan een gebruiker (inlogaccount).
 */
class Patient extends Model
{
    /** @use HasFactory<PatientFactory> */
    use HasFactory;

    public const CREATED_AT = 'datum_aangemaakt';

    public const UPDATED_AT = 'datum_gewijzigd';

    protected $fillable = [
        'gebruiker_id', 'patientnummer', 'voornaam', 'achternaam', 'geboortedatum',
        'geslacht', 'telefoonnummer', 'email', 'adres', 'is_actief', 'opmerking',
    ];

    protected function casts(): array
    {
        return [
            'geboortedatum' => 'date',
            'is_actief' => 'boolean',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function gebruiker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'gebruiker_id');
    }

    public function volledigeNaam(): string
    {
        return $this->voornaam.' '.$this->achternaam;
    }
}

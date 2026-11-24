<?php

namespace App\Models;

use Database\Factories\BeoordelingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Een beoordeling (score 1 t/m 5 en feedback) die een patiënt na een afspraak geeft.
 */
class Beoordeling extends Model
{
    /** @use HasFactory<BeoordelingFactory> */
    use HasFactory;

    public const CREATED_AT = 'datum_aangemaakt';

    public const UPDATED_AT = 'datum_gewijzigd';

    protected $table = 'beoordelingen';

    protected $fillable = ['patient_id', 'afspraak_id', 'score', 'feedback', 'is_actief', 'opmerking'];

    protected function casts(): array
    {
        return [
            'score' => 'integer',
            'is_actief' => 'boolean',
            'datum_aangemaakt' => 'datetime',
        ];
    }

    /** @return BelongsTo<Patient, $this> */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}

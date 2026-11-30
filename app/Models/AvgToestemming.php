<?php

namespace App\Models;

use Database\Factories\AvgToestemmingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * De AVG-toestemming die een patiënt heeft gegeven (gegevensverwerking en communicatie).
 */
class AvgToestemming extends Model
{
    /** @use HasFactory<AvgToestemmingFactory> */
    use HasFactory;

    public const CREATED_AT = 'datum_aangemaakt';

    public const UPDATED_AT = 'datum_gewijzigd';

    protected $table = 'avg_toestemmingen';

    protected $fillable = [
        'patient_id', 'toestemming_gegevensverwerking', 'toestemming_communicatie',
        'datum_akkoord', 'is_actief', 'opmerking',
    ];

    protected function casts(): array
    {
        return [
            'toestemming_gegevensverwerking' => 'boolean',
            'toestemming_communicatie' => 'boolean',
            'datum_akkoord' => 'datetime',
            'is_actief' => 'boolean',
        ];
    }

    /** @return BelongsTo<Patient, $this> */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}

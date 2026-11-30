<?php

namespace App\Models;

use Database\Factories\MeldingEnTipFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Een melding of mondzorgtip die de praktijk naar een patiënt stuurt.
 */
class MeldingEnTip extends Model
{
    /** @use HasFactory<MeldingEnTipFactory> */
    use HasFactory;

    public const CREATED_AT = 'datum_aangemaakt';

    public const UPDATED_AT = 'datum_gewijzigd';

    /** De drie soorten berichten waarop de patiënt kan filteren. */
    public const TYPES = ['Afspraakherinnering', 'Behandeladvies', 'Tip'];

    protected $table = 'melding_en_tips';

    protected $fillable = ['patient_id', 'titel', 'bericht', 'type', 'is_gelezen', 'is_actief', 'opmerking'];

    protected function casts(): array
    {
        return [
            'is_gelezen' => 'boolean',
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

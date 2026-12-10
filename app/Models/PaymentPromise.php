<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentPromise extends Model
{
    protected $guarded = [];

    protected $casts = [
        'published_at'          => 'date:d/m/Y H:i',
        'date'                  => 'date:d/m/Y',
        'anonymous'             => 'boolean',
        'deductible_receipt'    => 'boolean',
        'amount'                => 'decimal:2',
        'exchange_rate'         => 'float',
        'equivalent_amount_mxn' => 'decimal:2',
    ];

    /**
     * Relación con el Donante
     */
    public function donor(): BelongsTo
    {
        return $this->belongsTo(Donor::class);
    }

    /**
     * Relación con la Clave de Radiomaratón
     */
    public function radiomarathonKey(): BelongsTo
    {
        return $this->belongsTo(RadiomarathonKey::class);
    }
}

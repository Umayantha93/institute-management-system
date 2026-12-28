<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlatformInvoice extends Model
{
    protected $fillable = [
        'tenant_id',
        'service_month',
        'registered_students',
        'paying_students',
        'amount_cents',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'service_month' => 'date',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}

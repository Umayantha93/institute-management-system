<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Charge extends Model
{
    protected $fillable = [
        'tenant_id',
        'enrolment_id',
        'fee_month',
        'amount_cents',
        'paid_cents',
        'teacher_bps',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'fee_month' => 'date',
        ];
    }

    public function enrolment(): BelongsTo
    {
        return $this->belongsTo(Enrolment::class);
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(Allocation::class);
    }

    public function balanceCents(): int
    {
        return max(0, $this->amount_cents - $this->paid_cents);
    }
}

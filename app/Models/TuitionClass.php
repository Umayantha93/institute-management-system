<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TuitionClass extends Model
{
    protected $fillable = [
        'tenant_id',
        'teacher_membership_id',
        'name',
        'grade',
        'subject',
        'mode',
        'room',
        'weekday',
        'starts_at',
        'ends_at',
        'fee_cents',
        'teacher_bps',
        'capacity',
        'status',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Membership::class, 'teacher_membership_id');
    }

    public function enrolments(): HasMany
    {
        return $this->hasMany(Enrolment::class);
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(ClassSession::class);
    }
}

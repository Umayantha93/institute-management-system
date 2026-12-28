<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Enrolment extends Model
{
    protected $fillable = [
        'tenant_id',
        'student_id',
        'tuition_class_id',
        'status',
        'starts_on',
    ];

    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function tuitionClass(): BelongsTo
    {
        return $this->belongsTo(TuitionClass::class);
    }

    public function card(): HasOne
    {
        return $this->hasOne(Card::class)->whereNull('revoked_at');
    }

    public function charges(): HasMany
    {
        return $this->hasMany(Charge::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentNotice extends Model
{
    protected $fillable = [
        'tenant_id',
        'payment_id',
        'parent_name',
        'parent_mobile',
        'sms_body',
        'whatsapp_url',
        'status',
    ];

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }
}

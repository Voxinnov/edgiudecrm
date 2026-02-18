<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentHistory extends Model
{
    protected $fillable = [
        'lead_id', 'customer_id', 'amount_paid', 'remarks', 'paid_at'
    ];

    // Payment status constants
    const STATUS_PAID = 'paid';
    const STATUS_PARTIALLY_PAID = 'partially_paid';
    const STATUS_PENDING = 'pending';
    const STATUS_FAILED = 'failed';

    // Relationship with the lead
    public function lead()
    {
        return $this->belongsTo(Lead::class)->where('is_deleted', 'N');
    }
}

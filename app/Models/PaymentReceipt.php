<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentReceipt extends Model
{
    use HasFactory;

    protected $fillable = [
        'receipt_no',
        'razorpay_payment_id',
        'razorpay_order_id',
        'razorpay_signature',
        'is_verified',
        'customer_name',
        'customer_email',
        'customer_phone',
        'booking_reference',
        'notes',
        'amount',
        'currency',
        'status',
        'paid_at',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];
}

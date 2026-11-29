<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'option_type',
        'account_holder',
        'bank_name',
        'account_number',
        'ifsc_code',
        'branch_name',
        'accepted_cards',
        'upi_id',
        'qr_code',
        'gateway_url',
        'razorpay_key',
        'note',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'status' => 'boolean',
    ];
}

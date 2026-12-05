<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'user_id',
        'gateway_name',
        'payment_id',
        'trx_id',
        'invoice_no',
        'amount',
        'currency',
        'status',
        'customer_wallet',
        'raw_response'
    ];

    protected $casts = [
        'raw_response' => 'array'
    ];
}
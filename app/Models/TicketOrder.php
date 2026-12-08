<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketOrder extends Model
{
    public function getRouteKeyName(): string
    {
        return 'code';
    }
    
    protected $fillable = [
        'code',
        'customer_name',
        'whatsapp',
        'package_name',
        'day_type',
        'visit_date',
        'quantity',
        'unit_price',
        'total_amount',
        'payment_method',
        'payment_proof_path',
        'status',
    ];

    protected $casts = [
        'visit_date' => 'date',
        'quantity' => 'integer',
        'unit_price' => 'integer',
        'total_amount' => 'integer',
    ];
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketPrice extends Model
{
    protected $fillable = [
        'package_name',
        'weekday_price',
        'weekend_price',
    ];

    protected function casts(): array
    {
        return [
            'weekday_price' => 'integer',
            'weekend_price' => 'integer',
        ];
    }
}

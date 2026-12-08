<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupReservation extends Model
{
    protected $fillable = [
        'institution_name',
        'group_type',
        'visit_date',
        'participant_count',
        'pic_name',
        'whatsapp',
        'visitor_notes',
        'status',
        'admin_notes',
    ];

    protected $casts = [
        'visit_date' => 'date',
        'participant_count' => 'integer',
    ];
}
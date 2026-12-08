<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $table = 'feedbacks';

    protected $fillable = [
        'name',
        'phone',
        'type',
        'message',
        'is_handled',
        'handled_at',
    ];

    protected $casts = [
        'is_handled' => 'boolean',
        'handled_at' => 'datetime',
    ];

    /**
     * Format nomor HP ke format internasional WhatsApp (62...)
     */
    public function getWhatsappUrlAttribute(): string
    {
        $digits = preg_replace('/\D+/', '', $this->phone ?? '');
        if ($digits === '') {
            return '';
        }
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62' . $digits;
        }
        $text = rawurlencode("Halo {$this->name}, terima kasih atas {$this->type} Anda untuk Provit Farm Village.");
        return "https://wa.me/{$digits}?text={$text}";
    }
}
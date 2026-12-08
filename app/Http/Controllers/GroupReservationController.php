<?php

namespace App\Http\Controllers;

use App\Models\GroupReservation;
use Illuminate\Http\Request;

class GroupReservationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'institution_name' => ['required', 'string', 'max:150'],
            'group_type'       => ['required', 'in:Sekolah,Komunitas,Keluarga,Keluarga besar'],
            'visit_date'       => ['required', 'date', 'after_or_equal:today'],
            'participants'     => ['required', 'integer', 'min:10', 'max:2000'],
            'pic_name'         => ['required', 'string', 'max:120'],
            'whatsapp'         => ['required', 'string', 'max:25'],
            'visitor_notes'    => ['nullable', 'string', 'max:1000'],
        ]);

        GroupReservation::create([
            'institution_name'  => $validated['institution_name'],
            'group_type'        => $validated['group_type'],
            'visit_date'        => $validated['visit_date'],
            'participant_count' => $validated['participants'],
            'pic_name'          => $validated['pic_name'],
            'whatsapp'          => $validated['whatsapp'],
            'visitor_notes'     => $validated['visitor_notes'] ?? null,
            'status'            => 'baru',
        ]);

        return redirect(url('/#group-reservation-form'))
            ->with('group_reservation_success', 'Pengajuan reservasi rombongan berhasil dikirim! Tim ticketing akan segera menghubungi WhatsApp penanggung jawab.');
    }
}
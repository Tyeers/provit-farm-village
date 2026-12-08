<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GroupReservation;
use Illuminate\Http\Request;

class GroupReservationController extends Controller
{
    public function index()
    {
        $reservations = GroupReservation::query()->latest()->get();

        $newCount = GroupReservation::where('status', 'baru')->count();
        $confirmedCount = GroupReservation::where('status', 'dikonfirmasi')->count();
        $monthlyParticipants = GroupReservation::where('status', 'dikonfirmasi')
            ->whereYear('visit_date', now()->year)
            ->whereMonth('visit_date', now()->month)
            ->sum('participant_count');

        return view('admin.reservasi-rombongan', compact(
            'reservations',
            'newCount',
            'confirmedCount',
            'monthlyParticipants'
        ));
    }

    public function update(Request $request, GroupReservation $groupReservation)
    {
        $validated = $request->validate([
            'action' => ['required', 'in:confirm,reject,konfirmasi,tolak'],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $isConfirm = in_array($validated['action'], ['confirm', 'konfirmasi'], true);
        $newStatus = $isConfirm ? 'dikonfirmasi' : 'ditolak';

        $groupReservation->update([
            'status' => $newStatus,
            'admin_notes' => $validated['admin_note'] ?? null,
        ]);

        return redirect()
            ->route('admin.group-reservations.index')
            ->with('success', 'Reservasi dari ' . $groupReservation->institution_name . ' berhasil diperbarui menjadi ' . ucfirst($newStatus) . '.');
    }
}
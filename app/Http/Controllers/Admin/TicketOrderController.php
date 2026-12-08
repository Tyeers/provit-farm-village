<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TicketOrder;

class TicketOrderController extends Controller
{
    public function index()
    {
        $orders = TicketOrder::latest()->get();

        return view('admin.pemesanan-tiket', compact('orders'));
    }

    public function approve(TicketOrder $ticketOrder)
    {
        $ticketOrder->update(['status' => 'verified']);

        return back()->with('success', "Pesanan {$ticketOrder->code} berhasil diverifikasi.");
    }

    public function reject(TicketOrder $ticketOrder)
    {
        $ticketOrder->update(['status' => 'rejected']);

        return back()->with('success', "Pesanan {$ticketOrder->code} telah ditolak.");
    }
}
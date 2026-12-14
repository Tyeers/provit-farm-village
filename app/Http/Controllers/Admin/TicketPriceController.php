<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TicketPrice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketPriceController extends Controller
{
    public function index(): View
    {
        $ticketPrices = TicketPrice::query()->orderBy('id')->get();

        return view('admin.harga-tiket', compact('ticketPrices'));
    }

    public function update(Request $request, TicketPrice $ticketPrice): RedirectResponse
    {
        $validated = $request->validate([
            'weekday_price' => ['required', 'integer', 'min:0', 'max:10000000'],
            'weekend_price' => ['required', 'integer', 'min:0', 'max:10000000'],
        ]);

        $ticketPrice->update($validated);

        return redirect()
            ->route('admin.ticket-prices.index')
            ->with('success', 'Harga tiket berhasil diperbarui.');
    }
}

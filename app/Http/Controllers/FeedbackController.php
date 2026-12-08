<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:Kritik,Saran,Pertanyaan'],
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        Feedback::create([
            'type' => $validated['type'],
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'message' => $validated['message'],
            'is_handled' => false,
        ]);

        return redirect()
            ->to(url()->previous() . '#kritik-saran')
            ->with('feedback_success', 'Pesan Anda telah terkirim. Tim kami akan menghubungi nomor HP/WhatsApp yang dicantumkan.');
    }
}
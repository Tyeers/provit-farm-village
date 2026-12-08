<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeedbackController extends Controller
{
    public function index(Request $request): View
    {
        $query = Feedback::query()->latest();

        $type = $request->string('type')->toString();
        if (in_array($type, ['Kritik', 'Saran', 'Pertanyaan'], true)) {
            $query->where('type', $type);
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $feedbacks = $query->get();

        return view('admin.kritik-saran', [
            'feedbacks' => $feedbacks,
            'activeType' => in_array($type, ['Kritik', 'Saran', 'Pertanyaan'], true) ? $type : 'Semua',
            'unhandledCount' => Feedback::where('is_handled', false)->count(),
            'handledCount' => Feedback::where('is_handled', true)->count(),
            'totalCount' => Feedback::count(),
        ]);
    }

    public function markHandled(Feedback $feedback): RedirectResponse
    {
        $feedback->update([
            'is_handled' => true,
            'handled_at' => now(),
        ]);

        return redirect()
            ->route('admin.feedback.index')
            ->with('success', "Masukan dari {$feedback->name} ({$feedback->phone}) telah ditandai sudah ditanggapi.");
    }

    public function destroy(Feedback $feedback): RedirectResponse
    {
        $feedback->delete();

        return redirect()
            ->route('admin.feedback.index')
            ->with('success', 'Data kritik & saran berhasil dihapus.');
    }
}
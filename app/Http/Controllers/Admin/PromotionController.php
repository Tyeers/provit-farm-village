<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PromotionController extends Controller
{
    public function index(Request $request): View
    {
        $query = Promotion::query()->latest();

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('period', 'like', "%{$search}%");
            });
        }

        return view('admin.informasi-promosi', [
            'promotions' => $query->get(),
            'activeCount' => Promotion::where('status', 'Aktif')->count(),
            'draftCount' => Promotion::where('status', 'Draft')->count(),
            'scheduledCount' => Promotion::where('status', 'Terjadwal')->count(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'type' => ['required', 'string', 'in:Promo,Informasi'],
            'period' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['nullable', 'string', 'in:Aktif,Draft,Terjadwal'],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);

        $bannerPath = $request->hasFile('banner')
            ? Storage::disk('public')->putFile('promotions', $request->file('banner'))
            : null;

        $period = trim((string) ($validated['period'] ?? ''));
        $status = $validated['status'] ?? ($period === '' ? 'Draft' : 'Aktif');

        Promotion::create([
            'title' => $validated['title'],
            'type' => $validated['type'],
            'period' => $period !== '' ? $period : null,
            'description' => $validated['description'] ?? null,
            'status' => $status,
            'banner_path' => $bannerPath,
        ]);

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', 'Informasi & promosi berhasil disimpan.');
    }

    public function update(Request $request, Promotion $promotion): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'type' => ['required', 'string', 'in:Promo,Informasi'],
            'period' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['nullable', 'string', 'in:Aktif,Draft,Terjadwal'],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);

        $period = trim((string) ($validated['period'] ?? ''));

        $data = [
            'title' => $validated['title'],
            'type' => $validated['type'],
            'period' => $period !== '' ? $period : null,
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'] ?? ($period === '' ? 'Draft' : 'Aktif'),
        ];

        if ($request->hasFile('banner')) {
            if ($promotion->banner_path && Storage::disk('public')->exists($promotion->banner_path)) {
                Storage::disk('public')->delete($promotion->banner_path);
            }

            $data['banner_path'] = Storage::disk('public')->putFile('promotions', $request->file('banner'));
        }

        $promotion->update($data);

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', 'Informasi & promosi berhasil diperbarui.');
    }

    public function destroy(Promotion $promotion): RedirectResponse
    {
        if ($promotion->banner_path && Storage::disk('public')->exists($promotion->banner_path)) {
            Storage::disk('public')->delete($promotion->banner_path);
        }

        $promotion->delete();

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', 'Informasi & promosi berhasil dihapus.');
    }
}
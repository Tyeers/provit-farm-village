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
        $query = Promotion::query()->orderBy('id');

        $type = $request->string('type')->toString();
        if (in_array($type, ['Promo', 'Informasi'], true)) {
            $query->where('type', $type);
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('period', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $promotions = $query->get();

        return view('admin.informasi-promosi', [
            'promotions' => $promotions,
            'activeType' => in_array($type, ['Promo', 'Informasi'], true) ? $type : 'Semua',
            'activeCount' => Promotion::where('status', 'Aktif')->count(),
            'draftCount' => Promotion::where('status', 'Draft')->count(),
            'scheduledCount' => Promotion::where('status', 'Terjadwal')->count(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:Promo,Informasi'],
            'period' => ['nullable', 'string', 'max:120'],
            'status' => ['required', 'in:Aktif,Draft,Terjadwal'],
            'description' => ['nullable', 'string', 'max:1000'],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);

        $bannerPath = null;
        if ($request->hasFile('banner')) {
            $bannerPath = Storage::disk('public')->putFile('promotions', $request->file('banner'));
        }

        Promotion::create([
            'title' => $validated['title'],
            'type' => $validated['type'],
            'period' => $validated['period'] ?: '—',
            'status' => $validated['status'],
            'description' => $validated['description'] ?? '',
            'banner_path' => $bannerPath,
        ]);

        return redirect()
            ->route('admin.informasi-promosi')
            ->with('success', 'Informasi / promosi berhasil ditambahkan.');
    }

    public function update(Request $request, Promotion $promotion): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:Promo,Informasi'],
            'period' => ['nullable', 'string', 'max:120'],
            'status' => ['required', 'in:Aktif,Draft,Terjadwal'],
            'description' => ['nullable', 'string', 'max:1000'],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);

        $data = [
            'title' => $validated['title'],
            'type' => $validated['type'],
            'period' => $validated['period'] ?: '—',
            'status' => $validated['status'],
            'description' => $validated['description'] ?? '',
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
            ->with('success', 'Informasi / promosi berhasil diperbarui.');
    }

    public function destroy(Promotion $promotion): RedirectResponse
    {
        if ($promotion->banner_path && Storage::disk('public')->exists($promotion->banner_path)) {
            Storage::disk('public')->delete($promotion->banner_path);
        }

        $promotion->delete();

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', 'Informasi / promosi berhasil dihapus.');
    }
}
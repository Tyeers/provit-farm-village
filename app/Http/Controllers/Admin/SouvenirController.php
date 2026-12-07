<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Souvenir;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SouvenirController extends Controller
{
    public function index(Request $request): View
    {
        $query = Souvenir::query()->latest();

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $souvenirs = $query->get();

        return view('admin.souvenir', [
            'souvenirs' => $souvenirs,
            'totalProducts' => Souvenir::count(),
            'lowStockCount' => Souvenir::where('stock', '<=', 5)->count(),
            'categoryCount' => Souvenir::distinct('category')->count('category'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'in:Susu,Olahan,Merchandise,UMKM'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);

        // Menyimpan ke storage/app/public/souvenirs/<nama_acak>.jpg/png
        $path = $request->hasFile('image')
            ? Storage::disk('public')->putFile('souvenirs', $request->file('image'))
            : null;

        Souvenir::create([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'image_path' => $path,
        ]);

        return redirect()
            ->route('admin.souvenir.index')
            ->with('success', 'Souvenir berhasil ditambahkan dan gambar tersimpan ke storage.');
    }

    public function update(Request $request, Souvenir $souvenir): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'in:Susu,Olahan,Merchandise,UMKM'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'remove_image' => ['nullable'],
        ]);

        $data = [
            'name' => $validated['name'],
            'category' => $validated['category'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
        ];

        if ($request->hasFile('image')) {
            if ($souvenir->image_path && Storage::disk('public')->exists($souvenir->image_path)) {
                Storage::disk('public')->delete($souvenir->image_path);
            }
            $data['image_path'] = Storage::disk('public')->putFile('souvenirs', $request->file('image'));
        } elseif ($request->input('remove_image') === '1') {
            if ($souvenir->image_path && Storage::disk('public')->exists($souvenir->image_path)) {
                Storage::disk('public')->delete($souvenir->image_path);
            }
            $data['image_path'] = null;
        }

        $souvenir->update($data);

        return redirect()
            ->route('admin.souvenir.index')
            ->with('success', 'Data souvenir berhasil diperbarui.');
    }

    public function destroy(Souvenir $souvenir): RedirectResponse
    {
        if ($souvenir->image_path && Storage::disk('public')->exists($souvenir->image_path)) {
            Storage::disk('public')->delete($souvenir->image_path);
        }

        $souvenir->delete();

        return redirect()
            ->route('admin.souvenir.index')
            ->with('success', 'Souvenir dan file gambarnya berhasil dihapus.');
    }
}
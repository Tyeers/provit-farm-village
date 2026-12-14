<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use Illuminate\View\View;

class PromoController extends Controller
{
    public function index(): View
    {
        $promoSlides = Promotion::query()
            ->where('status', 'Aktif')
            ->whereNotNull('banner_path')
            ->where('banner_path', '!=', '')
            ->orderBy('id')
            ->get();

        return view('promo', [
            'promoSlides' => $promoSlides,
        ]);
    }
}
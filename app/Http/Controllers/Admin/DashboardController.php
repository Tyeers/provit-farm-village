<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use App\Models\GroupReservation;
use App\Models\TicketOrder;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();

        $ordersToday = TicketOrder::whereDate('created_at', $today)->count();
        $ordersYesterday = TicketOrder::whereDate('created_at', $yesterday)->count();
        $diffOrders = $ordersToday - $ordersYesterday;
        $ordersDiffText = ($diffOrders >= 0 ? '+' . $diffOrders : (string) $diffOrders) . ' dari kemarin';

        // Sesuaikan nilai status pending/menunggu verifikasi dengan data di DB Anda
        $pendingOrdersCount = TicketOrder::whereIn('status', ['pending', 'menunggu_verifikasi', 'waiting_verification'])->count();

        $newReservationsCount = Schema::hasTable('group_reservations')
            ? GroupReservation::whereIn('status', ['pending', 'menunggu', 'menunggu_konfirmasi'])->count()
            : 0;

        $unhandledFeedbackCount = 0;

        if (Schema::hasTable('feedbacks')) {
            if (Schema::hasColumn('feedbacks', 'status')) {
                $unhandledFeedbackCount = Feedback::whereIn('status', ['pending', 'belum_ditanggapi', 'unread'])
                    ->orWhereNull('status')
                    ->count();
            } elseif (Schema::hasColumn('feedbacks', 'is_handled')) {
                $unhandledFeedbackCount = Feedback::where('is_handled', false)->count();
            } elseif (Schema::hasColumn('feedbacks', 'handled_at')) {
                $unhandledFeedbackCount = Feedback::whereNull('handled_at')->count();
            } else {
                // Jika tabel feedbacks belum punya kolom status/penanganan, hitung seluruh entri atau set 0 sesuai kebutuhan
                $unhandledFeedbackCount = Feedback::count();
            }
        }

        // Chart 7 hari terakhir (H-6 sampai hari ini)
        $chartDays = [];
        $maxChartCount = 1;

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $count = TicketOrder::whereDate('created_at', $date)->count();
            $maxChartCount = max($maxChartCount, $count);

            $chartDays[] = [
                'label' => $date->locale('id')->isoFormat('ddd'), // Sen, Sel, Rab, Kam, Jum, Sab, Min
                'date_label' => $date->locale('id')->isoFormat('D MMM'),
                'count' => $count,
            ];
        }

        // Pemesanan terbaru (5 data terakhir)
        $recentOrders = TicketOrder::latest()->take(5)->get();

        return view('admin.dashboard', [
            'ordersToday' => $ordersToday,
            'ordersDiffText' => $ordersDiffText,
            'pendingOrdersCount' => $pendingOrdersCount,
            'newReservationsCount' => $newReservationsCount,
            'unhandledFeedbackCount' => $unhandledFeedbackCount,
            'chartDays' => $chartDays,
            'maxChartCount' => $maxChartCount,
            'recentOrders' => $recentOrders,
        ]);
    }
}
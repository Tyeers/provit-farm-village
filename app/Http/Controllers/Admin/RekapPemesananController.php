<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GroupReservation;
use App\Models\TicketOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RekapPemesananController extends Controller
{
    public function index(Request $request)
    {
        [$range, $startDate, $endDate] = $this->resolveDateRange($request);
        [$kpis, $chartItems, $rekapRows] = $this->buildReportData($startDate, $endDate);

        return view('admin.rekap-pemesanan', compact(
            'range',
            'startDate',
            'endDate',
            'kpis',
            'chartItems',
            'rekapRows'
        ));
    }

    public function exportExcel(Request $request): StreamedResponse
    {
        [, $startDate, $endDate] = $this->resolveDateRange($request);
        [, , $rekapRows] = $this->buildReportData($startDate, $endDate);

        $filename = 'rekap-pemesanan-' . $startDate->format('Ymd') . '-' . $endDate->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($rekapRows) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, ['Tanggal', 'Tiket Individu', 'Rombongan', 'Total Tiket', 'Status Pembayaran']);

            foreach ($rekapRows as $row) {
                fputcsv($out, [
                    $row['date'],
                    $row['individual_tickets'],
                    $row['group_info'],
                    $row['total_tickets'],
                    $row['payment_status'],
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function resolveDateRange(Request $request): array
    {
        $range = $request->query('range', '7d');
        $today = Carbon::today();

        if ($range === 'custom' && $request->filled('start_date') && $request->filled('end_date')) {
            $start = Carbon::parse($request->query('start_date'))->startOfDay();
            $end = Carbon::parse($request->query('end_date'))->endOfDay();
            if ($start->gt($end)) {
                [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
            }

            return ['custom', $start, $end];
        }

        return match ($range) {
            '30d'   => ['30d', $today->copy()->subDays(29)->startOfDay(), $today->copy()->endOfDay()],
            'month' => ['month', $today->copy()->startOfMonth(), $today->copy()->endOfMonth()],
            default => ['7d', $today->copy()->subDays(6)->startOfDay(), $today->copy()->endOfDay()],
        };
    }

    private function buildReportData(Carbon $startDate, Carbon $endDate): array
    {
        $ticketOrders = TicketOrder::whereBetween('visit_date', [
            $startDate->toDateString(),
            $endDate->toDateString(),
        ])->get();

        $groupReservations = GroupReservation::whereBetween('visit_date', [
            $startDate->toDateString(),
            $endDate->toDateString(),
        ])->get();

        $rejectedStatuses = ['rejected', 'ditolak'];
        $pendingStatuses = ['pending', 'baru'];
        $confirmedGroupStatuses = ['confirmed', 'dikonfirmasi'];

        $totalOrders = $ticketOrders->count() + $groupReservations->count();
        $individualTickets = (int) $ticketOrders->whereNotIn('status', $rejectedStatuses)->sum('quantity');
        $groupTickets = (int) $groupReservations->whereNotIn('status', $rejectedStatuses)->sum(
            fn ($g) => (int) ($g->participant_count ?? $g->participants ?? $g->quantity ?? 0)
        );
        $ticketsSold = $individualTickets + $groupTickets;

        $verifiedCount = $ticketOrders->where('status', 'verified')->count();
        $verifiedRate = $ticketOrders->count() > 0
            ? round(($verifiedCount / $ticketOrders->count()) * 100) . '%'
            : '0%';

        $confirmedGroupCount = $groupReservations->whereIn('status', $confirmedGroupStatuses)->count();

        $kpis = [
            'total_orders'            => number_format($totalOrders, 0, ',', '.'),
            'total_orders_meta'       => $ticketOrders->count() . ' tiket individu · ' . $groupReservations->count() . ' rombongan',
            'tickets_sold'            => number_format($ticketsSold, 0, ',', '.'),
            'tickets_sold_meta'       => $individualTickets . ' individu · ' . $groupTickets . ' peserta rombongan',
            'group_reservations'      => number_format($groupReservations->count(), 0, ',', '.'),
            'group_reservations_meta' => $confirmedGroupCount . ' rombongan terkonfirmasi',
            'verified_rate'           => $verifiedRate,
            'verified_rate_meta'      => $verifiedCount . ' dari ' . $ticketOrders->count() . ' pesanan tiket terverifikasi',
        ];

        $days = [];
        $cursor = $startDate->copy()->startOfDay();
        while ($cursor->lte($endDate)) {
            $dateKey = $cursor->toDateString();

            $dayTickets = $ticketOrders->filter(
                fn ($o) => $o->visit_date && Carbon::parse($o->visit_date)->toDateString() === $dateKey
            );
            $dayGroups = $groupReservations->filter(
                fn ($g) => $g->visit_date && Carbon::parse($g->visit_date)->toDateString() === $dateKey
            );

            $indQty = (int) $dayTickets->whereNotIn('status', $rejectedStatuses)->sum('quantity');
            $grpQty = (int) $dayGroups->whereNotIn('status', $rejectedStatuses)->sum(
                fn ($g) => (int) ($g->participant_count ?? $g->participants ?? $g->quantity ?? 0)
            );
            $dayTotal = $indQty + $grpQty;

            $hasAnyTransaction = $dayTickets->count() > 0 || $dayGroups->count() > 0;
            $pendingCount = $dayTickets->whereIn('status', $pendingStatuses)->count()
                + $dayGroups->whereIn('status', $pendingStatuses)->count();
            $verifiedDayCount = $dayTickets->where('status', 'verified')->count();
            $confirmedGroupDayCount = $dayGroups->whereIn('status', $confirmedGroupStatuses)->count();

            if (! $hasAnyTransaction) {
                $statusText = 'Tidak ada transaksi';
                $badgeClass = 'status-badge--pending';
            } elseif ($pendingCount > 0) {
                $statusText = "{$pendingCount} menunggu verifikasi";
                $badgeClass = 'status-badge--pending';
            } elseif ($verifiedDayCount > 0 || $confirmedGroupDayCount > 0) {
                $statusText = 'Terverifikasi';
                $badgeClass = 'status-badge--verified';
            } else {
                $statusText = 'Ditolak';
                $badgeClass = 'status-badge--rejected';
            }

            $days[] = [
                'date_key'           => $dateKey,
                'label'              => $cursor->translatedFormat('d M'),
                'date'               => $cursor->translatedFormat('d M Y'),
                'individual_tickets' => $indQty . ' tiket',
                'group_info'         => $dayGroups->count() > 0
                    ? ($dayGroups->count() . ' rombongan (' . $grpQty . ' org)')
                    : '0 rombongan',
                'total_tickets'      => $dayTotal . ' tiket',
                'numeric_total'      => $dayTotal,
                'payment_status'     => $statusText,
                'badge_class'        => $badgeClass,
            ];

            $cursor->addDay();
        }

        $maxVal = max(1, collect($days)->max('numeric_total'));
        $chartItems = collect($days)->map(fn ($d) => [
            'label'   => $d['label'],
            'value'   => $d['numeric_total'] . ' tiket',
            'percent' => $d['numeric_total'] > 0 ? max(10, (int) round(($d['numeric_total'] / $maxVal) * 100)) : 4,
            'accent'  => $d['date_key'] === Carbon::today()->toDateString(),
        ])->all();

        $rekapRows = collect($days)->reverse()->values()->all();

        return [$kpis, $chartItems, $rekapRows];
    }
}
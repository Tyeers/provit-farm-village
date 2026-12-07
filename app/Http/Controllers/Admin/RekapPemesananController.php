<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RekapPemesananController extends Controller
{
    public function index(Request $request): View
    {
        $range = $request->string('range', '7d')->toString();

        $datasets = [
            '7d' => [
                'kpis' => [
                    'total_orders' => 128,
                    'total_orders_meta' => '7 hari terakhir',
                    'tickets_sold' => 412,
                    'tickets_sold_meta' => 'Individu + rombongan',
                    'group_reservations' => 9,
                    'group_reservations_meta' => '2 menunggu konfirmasi',
                    'verified_rate' => '94%',
                    'verified_rate_meta' => 'Contoh data',
                ],
                'chart' => [
                    ['label' => 'Sen', 'value' => 38, 'percent' => 34, 'accent' => false],
                    ['label' => 'Sel', 'value' => 32, 'percent' => 28, 'accent' => false],
                    ['label' => 'Rab', 'value' => 46, 'percent' => 42, 'accent' => false],
                    ['label' => 'Kam', 'value' => 36, 'percent' => 32, 'accent' => false],
                    ['label' => 'Jum', 'value' => 54, 'percent' => 50, 'accent' => false],
                    ['label' => 'Sab', 'value' => 126, 'percent' => 92, 'accent' => true],
                    ['label' => 'Min', 'value' => 99, 'percent' => 74, 'accent' => true],
                ],
                'rows' => [
                    [
                        'date' => 'Sab, 12 Des',
                        'individual_tickets' => '86',
                        'group_info' => '1 (40 org)',
                        'total_tickets' => '126',
                        'payment_status' => 'Terverifikasi',
                        'badge_class' => 'status-badge--verified',
                    ],
                    [
                        'date' => 'Min, 13 Des',
                        'individual_tickets' => '74',
                        'group_info' => '1 (25 org)',
                        'total_tickets' => '99',
                        'payment_status' => '3 menunggu',
                        'badge_class' => 'status-badge--pending',
                    ],
                    [
                        'date' => 'Jum, 11 Des',
                        'individual_tickets' => '40',
                        'group_info' => '—',
                        'total_tickets' => '40',
                        'payment_status' => 'Terverifikasi',
                        'badge_class' => 'status-badge--verified',
                    ],
                ],
            ],
            '30d' => [
                'kpis' => [
                    'total_orders' => 514,
                    'total_orders_meta' => '30 hari terakhir',
                    'tickets_sold' => 1640,
                    'tickets_sold_meta' => 'Individu + rombongan',
                    'group_reservations' => 34,
                    'group_reservations_meta' => '4 menunggu konfirmasi',
                    'verified_rate' => '96%',
                    'verified_rate_meta' => '30 hari terakhir',
                ],
                'chart' => [
                    ['label' => 'Sen', 'value' => 140, 'percent' => 36, 'accent' => false],
                    ['label' => 'Sel', 'value' => 125, 'percent' => 30, 'accent' => false],
                    ['label' => 'Rab', 'value' => 160, 'percent' => 44, 'accent' => false],
                    ['label' => 'Kam', 'value' => 150, 'percent' => 40, 'accent' => false],
                    ['label' => 'Jum', 'value' => 195, 'percent' => 54, 'accent' => false],
                    ['label' => 'Sab', 'value' => 450, 'percent' => 94, 'accent' => true],
                    ['label' => 'Min', 'value' => 420, 'percent' => 82, 'accent' => true],
                ],
                'rows' => [
                    [
                        'date' => 'Sab, 12 Des',
                        'individual_tickets' => '86',
                        'group_info' => '1 (40 org)',
                        'total_tickets' => '126',
                        'payment_status' => 'Terverifikasi',
                        'badge_class' => 'status-badge--verified',
                    ],
                    [
                        'date' => 'Min, 13 Des',
                        'individual_tickets' => '74',
                        'group_info' => '1 (25 org)',
                        'total_tickets' => '99',
                        'payment_status' => '3 menunggu',
                        'badge_class' => 'status-badge--pending',
                    ],
                    [
                        'date' => 'Jum, 11 Des',
                        'individual_tickets' => '40',
                        'group_info' => '—',
                        'total_tickets' => '40',
                        'payment_status' => 'Terverifikasi',
                        'badge_class' => 'status-badge--verified',
                    ],
                ],
            ],
            'month' => [
                'kpis' => [
                    'total_orders' => 236,
                    'total_orders_meta' => 'Bulan Desember',
                    'tickets_sold' => 785,
                    'tickets_sold_meta' => 'Individu + rombongan',
                    'group_reservations' => 16,
                    'group_reservations_meta' => '2 menunggu konfirmasi',
                    'verified_rate' => '95%',
                    'verified_rate_meta' => 'Bulan berjalan',
                ],
                'chart' => [
                    ['label' => 'Sen', 'value' => 64, 'percent' => 35, 'accent' => false],
                    ['label' => 'Sel', 'value' => 58, 'percent' => 30, 'accent' => false],
                    ['label' => 'Rab', 'value' => 72, 'percent' => 42, 'accent' => false],
                    ['label' => 'Kam', 'value' => 68, 'percent' => 38, 'accent' => false],
                    ['label' => 'Jum', 'value' => 92, 'percent' => 52, 'accent' => false],
                    ['label' => 'Sab', 'value' => 224, 'percent' => 92, 'accent' => true],
                    ['label' => 'Min', 'value' => 209, 'percent' => 78, 'accent' => true],
                ],
                'rows' => [
                    [
                        'date' => 'Sab, 12 Des',
                        'individual_tickets' => '86',
                        'group_info' => '1 (40 org)',
                        'total_tickets' => '126',
                        'payment_status' => 'Terverifikasi',
                        'badge_class' => 'status-badge--verified',
                    ],
                    [
                        'date' => 'Min, 13 Des',
                        'individual_tickets' => '74',
                        'group_info' => '1 (25 org)',
                        'total_tickets' => '99',
                        'payment_status' => '3 menunggu',
                        'badge_class' => 'status-badge--pending',
                    ],
                    [
                        'date' => 'Jum, 11 Des',
                        'individual_tickets' => '40',
                        'group_info' => '—',
                        'total_tickets' => '40',
                        'payment_status' => 'Terverifikasi',
                        'badge_class' => 'status-badge--verified',
                    ],
                ],
            ],
        ];

        $selected = $datasets[$range] ?? $datasets['7d'];

        return view('admin.rekap-pemesanan', [
            'range' => $range,
            'kpis' => $selected['kpis'],
            'chartItems' => $selected['chart'],
            'rekapRows' => $selected['rows'],
        ]);
    }

    public function exportExcel(Request $request): StreamedResponse
    {
        $range = $request->string('range', '7d')->toString();
        $fileName = "rekap-pemesanan-{$range}-" . now()->format('Y-m-d') . '.csv';

        $rows = [
            ['Sab, 12 Des', '86', '1 (40 org)', '126', 'Terverifikasi'],
            ['Min, 13 Des', '74', '1 (25 org)', '99', '3 menunggu'],
            ['Jum, 11 Des', '40', '—', '40', 'Terverifikasi'],
        ];

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, ['Tanggal', 'Tiket Individu', 'Rombongan', 'Total Tiket', 'Status Pembayaran']);
            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }
            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
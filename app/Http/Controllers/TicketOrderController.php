<?php

namespace App\Http\Controllers;

use App\Models\TicketOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TicketOrderController extends Controller
{
    private array $packagePrices = [
        'Tiket Reguler (Sapera)' => ['weekday' => 20000, 'weekend' => 25000],
        'Tiket Paket Anglo'       => ['weekday' => 30000, 'weekend' => 35000],
        'Tiket Paket Merino'      => ['weekday' => 45000, 'weekend' => 50000],
    ];

    public function createFromIndex(Request $request)
    {
        $packageName = $request->input('ticket_package', 'Tiket Reguler (Sapera)');
        $dayType = $request->input('day_type', 'weekday') === 'weekend' ? 'weekend' : 'weekday';
        $qty = max(1, (int) preg_replace('/\D/', '', (string) $request->input('quantity', '1')));
        $unitPrice = $this->packagePrices[$packageName][$dayType] ?? 20000;
        $subtotal = $unitPrice * $qty;
        $dayLabel = $dayType === 'weekend' ? 'Weekend & Public Holiday' : 'Weekday';

        $picName = trim((string) ($request->input('pic_name') ?: $request->input('customer_name') ?: 'Pengunjung'));
        $rawWa = trim((string) $request->input('whatsapp', ''));
        $cleanWa = $this->formatWaNumber($rawWa) ?: ($rawWa !== '' ? $rawWa : '-');

        $orderCode = 'PFV-' . now()->format('y') . str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT);
        $rawVisitDate = $request->filled('visit_date') ? (string) $request->input('visit_date') : now()->toDateString();

        $draftOrder = [
            'code'           => $orderCode,
            'customer_name'  => $picName,
            'whatsapp'       => $cleanWa,
            'package_name'   => $packageName,
            'day_type'       => $dayType,
            'raw_visit_date' => $rawVisitDate,
            'status'         => 'Menunggu pembayaran',
            'visit_date'     => $request->filled('visit_date') ? $rawVisitDate : 'Belum dipilih',
            'items'          => [
                [
                    'name'       => "{$packageName} ({$dayLabel})",
                    'qty'        => $qty,
                    'unit_price' => $unitPrice,
                    'subtotal'   => $subtotal,
                ],
            ],
            'total_amount'   => $subtotal,
            'back_url'       => url('/#tiket'),
            'submit_url'     => route('tickets.payment.confirm'),
        ];

        session(['pending_ticket_draft' => $draftOrder]);

        return view('tiket.pembayaran', ['order' => $draftOrder]);
    }

    private function formatWaNumber(?string $phone): string
    {
        $digits = preg_replace('/\D/', '', (string) $phone) ?? '';

        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }

        return $digits;
    }

    public function confirmPayment(Request $request)
    {
        $validated = $request->validate([
            'order_code'     => ['required', 'string', 'max:50'],
            'payment_method' => ['required', 'in:transfer_bank,qris,e_wallet'],
            'payment_proof'  => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'after_action'   => ['nullable', 'in:web,whatsapp'],
        ], [
            'payment_proof.required' => 'Silakan unggah gambar bukti pembayaran terlebih dahulu.',
            'payment_proof.image'    => 'File bukti pembayaran harus berupa gambar (JPG/PNG).',
        ]);

        $draft = session('pending_ticket_draft', []);
        $proofPath = Storage::disk('public')->putFile('payments', $request->file('payment_proof'));

        $packageName = $draft['package_name'] ?? 'Tiket Reguler (Sapera)';
        $dayType = $draft['day_type'] ?? 'weekday';
        $qty = (int) ($draft['items'][0]['qty'] ?? ($draft['quantity'] ?? 1));
        $unitPrice = (int) ($draft['items'][0]['unit_price'] ?? ($draft['unit_price'] ?? ($this->packagePrices[$packageName][$dayType] ?? 20000)));
        $totalAmount = (int) ($draft['total_amount'] ?? ($qty * $unitPrice));
        $visitDate = $draft['raw_visit_date'] ?? now()->toDateString();
        $code = trim((string) $validated['order_code']);

        $customerName = trim((string) ($draft['customer_name'] ?? 'Pengunjung')) ?: 'Pengunjung';
        $rawDraftWa = trim((string) ($draft['whatsapp'] ?? ''));
        $whatsapp = $this->formatWaNumber($rawDraftWa) ?: ($rawDraftWa !== '' ? $rawDraftWa : '-');

        $ticketOrder = DB::transaction(function () use (
            $code,
            $customerName,
            $whatsapp,
            $packageName,
            $dayType,
            $visitDate,
            $qty,
            $unitPrice,
            $totalAmount,
            $validated,
            $proofPath
        ) {
            $existingOrders = TicketOrder::where('code', $code)->get();
            foreach ($existingOrders as $oldOrder) {
                if ($oldOrder->payment_proof_path && $oldOrder->payment_proof_path !== $proofPath) {
                    Storage::disk('public')->delete($oldOrder->payment_proof_path);
                }
                $oldOrder->delete();
            }

            return TicketOrder::create([
                'code'               => $code,
                'customer_name'      => $customerName,
                'whatsapp'           => $whatsapp,
                'package_name'       => $packageName,
                'day_type'           => $dayType,
                'visit_date'         => $visitDate,
                'quantity'           => $qty,
                'unit_price'         => $unitPrice,
                'total_amount'       => $totalAmount,
                'payment_method'     => $validated['payment_method'],
                'payment_proof_path' => $proofPath,
                'status'             => 'pending',
            ]);
        });

        $resolvedDate = $ticketOrder->visit_date ?: $visitDate;
        $carbonDate = $resolvedDate ? Carbon::parse($resolvedDate) : null;
        $dayLabel = $ticketOrder->day_type === 'weekend' ? 'Weekend & Public Holiday' : 'Weekday';

        $order = [
            'code'           => $ticketOrder->code,
            'customer_name'  => $ticketOrder->customer_name,
            'whatsapp'       => $ticketOrder->whatsapp,
            'package_name'   => $ticketOrder->package_name,
            'day_type'       => $ticketOrder->day_type,
            'raw_visit_date' => $carbonDate ? $carbonDate->toDateString() : $visitDate,
            'status'         => 'Menunggu verifikasi',
            'visit_date'     => $carbonDate ? $carbonDate->translatedFormat('d M Y') : '-',
            'items'          => [
                [
                    'name'       => "{$ticketOrder->package_name} ({$dayLabel})",
                    'qty'        => $ticketOrder->quantity,
                    'unit_price' => $ticketOrder->unit_price,
                    'subtotal'   => $ticketOrder->total_amount,
                ],
            ],
            'total_amount'   => $ticketOrder->total_amount,
            'back_url'       => url('/#tiket'),
            'submit_url'     => route('tickets.payment.confirm'),
        ];

        session([
            'pending_ticket_draft' => $order,
            'payment_info'         => [
                'method'     => $ticketOrder->payment_method,
                'proof_path' => $ticketOrder->payment_proof_path,
                'open_wa'    => ($validated['after_action'] ?? 'web') === 'whatsapp',
            ],
        ]);

        return view('tiket.pembayaran', compact('order'));
    }
}
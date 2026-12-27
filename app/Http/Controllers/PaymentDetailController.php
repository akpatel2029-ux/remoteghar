<?php

namespace App\Http\Controllers;

use App\Models\PaymentDetail;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Services\GoogleSheetSyncService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaymentDetailController extends Controller
{
    public function publicForm(Request $request): View
    {
        $settings = SiteSetting::allAsArray();
        $projects = Project::orderBy('title')->get();
        $submitted = session('payment_submitted');

        return view('pages.collect-payment-details', compact('settings', 'projects', 'submitted'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'upi_id' => ['required', 'string', 'max:120'],
            'bank_account' => ['nullable', 'string', 'max:120'],
            'ifsc_code' => ['nullable', 'string', 'max:40'],
            'project_name' => ['nullable', 'string', 'max:180'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $record = PaymentDetail::create($validated + [
            'status' => 'pending',
            'total_amount' => 0,
            'paid_amount' => 0,
            'remaining_amount' => 0,
        ]);
        GoogleSheetSyncService::upsertRow('PaymentDetails', GoogleSheetSyncService::formatPaymentDetailRow($record));

        return back()
            ->with('success', 'Your payment details have been submitted to the Payment Department!')
            ->with('payment_submitted', $record->name);
    }

    public function updateStatus(Request $request, PaymentDetail $paymentDetail): RedirectResponse
    {
        if (!Auth::check() || (!Auth::user()->is_admin && Auth::user()->role !== 'hr')) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:pending,verified,partial,paid'],
            'total_amount' => ['nullable', 'numeric', 'min:0'],
            'paid_amount' => ['nullable', 'numeric', 'min:0'],
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        $total = isset($validated['total_amount']) ? (float) $validated['total_amount'] : (float) ($paymentDetail->total_amount ?? 0);
        $paid = isset($validated['paid_amount']) ? (float) $validated['paid_amount'] : (float) ($paymentDetail->paid_amount ?? 0);

        if ($validated['status'] === 'paid' && $total > 0 && $paid < $total) {
            $paid = $total;
        }
        $remaining = max(0, $total - $paid);

        if ($total > 0 && $paid > 0 && $remaining > 0 && $validated['status'] === 'pending') {
            $validated['status'] = 'partial';
        } elseif ($total > 0 && $paid >= $total && $validated['status'] !== 'paid') {
            $validated['status'] = 'paid';
            $remaining = 0;
        }

        $paymentDetail->update([
            'status' => $validated['status'],
            'total_amount' => $total,
            'paid_amount' => $paid,
            'remaining_amount' => $remaining,
            'admin_note' => $validated['admin_note'] ?? $paymentDetail->admin_note,
            'paid_at' => in_array($validated['status'], ['partial', 'paid'], true) ? ($paymentDetail->paid_at ?? now()) : null,
        ]);

        GoogleSheetSyncService::upsertRow('PaymentDetails', GoogleSheetSyncService::formatPaymentDetailRow($paymentDetail->fresh()));

        return back()->with('success', 'Payment updated for ' . $paymentDetail->name . ' (' . ucfirst($paymentDetail->status) . ').');
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        if (!Auth::check() || (!Auth::user()->is_admin && Auth::user()->role !== 'hr')) {
            abort(403);
        }

        $statusFilter = $request->query('status', 'all');
        $query = PaymentDetail::latest();
        if (in_array($statusFilter, ['pending', 'verified', 'partial', 'paid'], true)) {
            $query->where('status', $statusFilter);
        }
        $rows = $query->get();

        $filename = 'remoteghar-payment-sheet-' . $statusFilter . '-' . date('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, [
                'ID', 'Name', 'Email', 'WhatsApp', 'Project',
                'UPI ID', 'Bank Account', 'IFSC Code',
                'Status', 'Total Amount (INR)', 'Paid Amount (INR)', 'Remaining Amount (INR)',
                'UTR / Admin Note', 'Paid At', 'Submitted At',
            ]);
            foreach ($rows as $r) {
                $total = (float) ($r->total_amount ?? 0);
                $paid = (float) ($r->paid_amount ?? 0);
                $remaining = max(0, $total - $paid);
                fputcsv($out, [
                    $r->id,
                    $r->name,
                    $r->email,
                    $r->whatsapp,
                    $r->project_name ?? '',
                    $r->upi_id,
                    $r->bank_account ?? '',
                    $r->ifsc_code ?? '',
                    strtoupper($r->status ?? 'pending'),
                    number_format($total, 2, '.', ''),
                    number_format($paid, 2, '.', ''),
                    number_format($remaining, 2, '.', ''),
                    $r->admin_note ?? '',
                    optional($r->paid_at)->toDateTimeString() ?? '',
                    optional($r->created_at)->toDateTimeString() ?? '',
                ]);
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}

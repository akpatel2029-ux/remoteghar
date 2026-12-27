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

        $record = PaymentDetail::create($validated + ['status' => 'pending']);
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
            'status' => ['required', 'in:pending,verified,paid'],
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        $paymentDetail->update($validated);
        GoogleSheetSyncService::upsertRow('PaymentDetails', GoogleSheetSyncService::formatPaymentDetailRow($paymentDetail->fresh()));

        return back()->with('success', 'Payment detail status updated for ' . $paymentDetail->name . '.');
    }
}

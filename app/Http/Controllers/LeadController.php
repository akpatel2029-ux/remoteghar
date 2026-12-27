<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\SiteSetting;
use App\Services\GoogleSheetSyncService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeadController extends Controller
{
    /**
     * Public Calling-Team Leads Board (/lids) — No login required.
     */
    public function publicBoard(Request $request): View
    {
        GoogleSheetSyncService::ensureAutoSynced();

        $settings = SiteSetting::allAsArray();
        $statusFilter = trim((string) $request->query('status', 'all'));
        $search = trim((string) $request->query('q', ''));

        $query = Lead::latest();
        if ($statusFilter !== '' && $statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('assigned_to', 'like', "%{$search}%");
            });
        }

        $leads = $query->get();
        $allLeads = Lead::all();

        $leadStats = [
            'total' => $allLeads->count(),
            'new' => $allLeads->where('status', 'new')->count(),
            'called' => $allLeads->where('status', 'called')->count(),
            'interested' => $allLeads->where('status', 'interested')->count(),
            'follow_up' => $allLeads->where('status', 'follow_up')->count(),
            'converted' => $allLeads->where('status', 'converted')->count(),
            'total_calls' => (int) $allLeads->sum('call_count'),
        ];

        return view('pages.lids', compact('settings', 'leads', 'leadStats', 'statusFilter', 'search'));
    }

    /**
     * Update call tracking from /lids without requiring login.
     */
    public function trackCall(Request $request, Lead $lead): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,called,interested,follow_up,converted,not_interested'],
            'assigned_to' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'increment_call' => ['nullable', 'boolean'],
        ]);

        $increment = $request->boolean('increment_call', true);

        $lead->update([
            'status' => $validated['status'],
            'assigned_to' => $validated['assigned_to'] ?? $lead->assigned_to,
            'notes' => $validated['notes'] ?? $lead->notes,
            'call_count' => $increment ? ($lead->call_count + 1) : $lead->call_count,
            'last_called_at' => $increment ? now() : $lead->last_called_at,
        ]);

        GoogleSheetSyncService::upsertRow('Leads', GoogleSheetSyncService::formatLeadRow($lead->fresh()));

        return back()->with('success', 'Call tracking updated for ' . $lead->name . '.');
    }
}

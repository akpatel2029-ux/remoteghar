<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\SiteSetting;
use App\Services\BulkImportService;
use App\Services\GoogleSheetSyncService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Illuminate\View\View;

class LeadController extends Controller
{
    /**
     * Public Calling-Sheet & Lead Management (/lead) — No login required.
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

    public function storePublicLead(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:160'],
            'city' => ['nullable', 'string', 'max:100'],
            'assigned_to' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $lead = Lead::create($validated + [
            'status' => 'new',
            'source' => 'Calling Sheet',
            'created_by' => Auth::check() ? Auth::user()->name : 'Calling Team',
        ]);

        GoogleSheetSyncService::upsertRow('Leads', GoogleSheetSyncService::formatLeadRow($lead));

        return back()->with('success', 'Lead added to Calling Sheet!');
    }

    /**
     * Bulk import leads from Excel (.xlsx) or CSV/TXT file or pasted lines.
     */
    public function bulkImport(Request $request): RedirectResponse
    {
        $request->validate([
            'lead_file' => ['nullable', 'file', 'mimes:csv,txt,xlsx', 'max:5120'],
            'bulk_text' => ['nullable', 'string', 'max:50000'],
            'default_assigned_to' => ['nullable', 'string', 'max:120'],
        ]);

        $rows = [];
        if ($request->hasFile('lead_file')) {
            $rows = BulkImportService::parseSpreadsheetFile($request->file('lead_file'));
        } elseif ($request->filled('bulk_text')) {
            $lines = preg_split('/\r\n|\r|\n/', trim((string) $request->input('bulk_text')));
            foreach ($lines as $line) {
                if (trim($line) === '') {
                    continue;
                }
                $rows[] = str_contains($line, "\t") ? str_getcsv($line, "\t") : str_getcsv($line);
            }
        }

        if (empty($rows)) {
            return back()->with('error', 'Please upload a CSV/Excel (.xlsx) file or paste lead rows.');
        }

        $imported = 0;
        $defaultCaller = trim((string) $request->input('default_assigned_to', ''));
        $createdBy = Auth::check() ? Auth::user()->name : 'Bulk Import';

        foreach ($rows as $idx => $row) {
            $col0 = trim((string) ($row[0] ?? ''));
            $col1 = trim((string) ($row[1] ?? ''));
            // Skip header row
            if ($idx === 0 && (str_contains(strtolower($col0), 'name') || str_contains(strtolower($col1), 'phone'))) {
                continue;
            }
            if ($col0 === '' && $col1 === '') {
                continue;
            }
            $name = $col0 ?: 'Lead #' . ($idx + 1);
            $phone = $col1 ?: $col0;
            if ($phone === '') {
                continue;
            }

            $lead = Lead::create([
                'name' => mb_substr($name, 0, 120),
                'phone' => mb_substr($phone, 0, 40),
                'email' => !empty($row[2]) ? trim((string) $row[2]) : null,
                'city' => !empty($row[3]) ? trim((string) $row[3]) : null,
                'assigned_to' => !empty($row[4]) ? trim((string) $row[4]) : ($defaultCaller ?: null),
                'notes' => !empty($row[5]) ? trim((string) $row[5]) : null,
                'source' => 'Excel/CSV Import',
                'status' => 'new',
                'created_by' => $createdBy,
            ]);
            GoogleSheetSyncService::upsertRow('Leads', GoogleSheetSyncService::formatLeadRow($lead));
            $imported++;
        }

        return back()->with('success', "Imported {$imported} leads into the Calling Sheet!");
    }

    public function exportCallingSheet()
    {
        $leads = Lead::latest()->get();
        $csv = "ID,Name,Phone,Email,City,Assigned Caller,Status,Call Count,Last Called,Notes\n";
        foreach ($leads as $l) {
            $csv .= implode(',', [
                $l->id,
                '"' . str_replace('"', '""', $l->name) . '"',
                '"' . str_replace('"', '""', $l->phone) . '"',
                '"' . str_replace('"', '""', (string) $l->email) . '"',
                '"' . str_replace('"', '""', (string) $l->city) . '"',
                '"' . str_replace('"', '""', (string) $l->assigned_to) . '"',
                $l->status,
                $l->call_count,
                '"' . optional($l->last_called_at)->toDateTimeString() . '"',
                '"' . str_replace('"', '""', (string) $l->notes) . '"',
            ]) . "\n";
        }

        return Response::make($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="remoteghar-calling-sheet.csv"',
        ]);
    }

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

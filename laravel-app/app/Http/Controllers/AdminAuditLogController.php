<?php

namespace App\Http\Controllers;

use App\Models\AdminAuditLog;
use App\Models\User;
use App\Support\CsvSanitizer;
use Illuminate\Http\Request;

class AdminAuditLogController extends Controller
{
    private function filters(Request $request): array
    {
        $validated = $request->validate([
            'action' => 'nullable|string|max:80',
            'admin_id' => 'nullable|integer',
            'q' => 'nullable|string|max:120',
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
        ]);

        return array_filter($validated, fn ($v) => $v !== null && $v !== '');
    }

    public function index(Request $request)
    {
        $filters = $this->filters($request);

        $logs = AdminAuditLog::with('admin')
            ->filter($filters)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $actionGroups = AdminAuditLog::query()
            ->select('action')
            ->distinct()
            ->pluck('action')
            ->map(fn ($a) => AdminAuditLog::actionGroup((string) $a))
            ->unique()
            ->sort()
            ->values();

        $admins = User::where('role', 'admin')->orderBy('name')->get(['id', 'name']);

        $summary = [
            'total' => AdminAuditLog::count(),
            'today' => AdminAuditLog::whereDate('created_at', today())->count(),
            'week' => AdminAuditLog::where('created_at', '>=', now()->subDays(7))->count(),
            'deletions' => AdminAuditLog::where('action', 'like', '%.delete')->count(),
        ];

        return view('dashboard.admin-audit-logs', compact('logs', 'filters', 'actionGroups', 'admins', 'summary'));
    }

    public function export(Request $request)
    {
        $filters = $this->filters($request);
        $filename = 'audit-log-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($filters) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Waktu', 'Admin', 'Aksi', 'Target', 'Deskripsi', 'IP Address']);

            AdminAuditLog::with('admin')
                ->filter($filters)
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->chunk(500, function ($chunk) use ($out) {
                    foreach ($chunk as $log) {
                        fputcsv($out, [
                            $log->created_at?->format('Y-m-d H:i:s'),
                            CsvSanitizer::cell($log->admin?->name ?? 'System'),
                            CsvSanitizer::cell($log->action),
                            CsvSanitizer::cell(trim(($log->target_type ?? '') . ' ' . ($log->target_id ?? ''))),
                            CsvSanitizer::cell($log->description),
                            CsvSanitizer::cell($log->ip_address ?? '-'),
                        ]);
                    }
                });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}

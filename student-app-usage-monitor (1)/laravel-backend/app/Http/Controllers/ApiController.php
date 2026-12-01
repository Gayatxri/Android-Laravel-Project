<?php

namespace App\Http\Controllers;

use App\Models\UsageLog;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'register_number' => ['required', 'string', 'max:50'],
            'logs' => ['required', 'array', 'min:1', 'max:1000'],
            'logs.*.package_name' => ['required', 'string', 'max:191'],
            'logs.*.timestamp' => ['required', 'date'],
            'logs.*.timestamp_ms' => ['required', 'integer', 'min:0'],
        ]);

        $registerNumber = strtoupper(trim($validated['register_number']));
        $now = Carbon::now();
        $rows = [];

        foreach ($validated['logs'] as $log) {
            $rows[] = [
                'register_number' => $registerNumber,
                'package_name' => trim($log['package_name']),
                'logged_at' => Carbon::parse($log['timestamp'])->format('Y-m-d H:i:s'),
                'timestamp_ms' => (int) $log['timestamp_ms'],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        // Duplicate-safe insert leveraging unique(register_number, package_name, timestamp_ms)
        $inserted = UsageLog::insertOrIgnore($rows);

        return response()->json([
            'status' => 'ok',
            'register_number' => $registerNumber,
            'received' => count($rows),
            'inserted' => $inserted,
        ], 201);
    }
}

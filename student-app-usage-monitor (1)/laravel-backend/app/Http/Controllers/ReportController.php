<?php

namespace App\Http\Controllers;

use App\Exports\UsageReportExport;
use App\Imports\RosterImport;
use App\Models\UsageLog;
use App\Services\AppNameMapper;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    public function index(): View
    {
        return view('admin.report');
    }

    public function download(Request $request, AppNameMapper $appNameMapper): BinaryFileResponse
    {
        $validated = $request->validate([
            'roster' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
            'date' => ['required', 'date_format:Y-m-d'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        ]);

        $rosterImport = new RosterImport();
        Excel::import($rosterImport, $request->file('roster'));
        $students = $rosterImport->getStudents();

        $startDateTime = $validated['date'] . ' ' . $validated['start_time'] . ':00';
        $endDateTime = $validated['date'] . ' ' . $validated['end_time'] . ':59';

        $registerNumbers = array_values(array_unique(array_column($students, 'register_number')));

        $logsByRegister = collect();
        if (!empty($registerNumbers)) {
            $logsByRegister = UsageLog::query()
                ->select(['register_number', 'package_name'])
                ->whereIn('register_number', $registerNumbers)
                ->whereBetween('logged_at', [$startDateTime, $endDateTime])
                ->get()
                ->groupBy('register_number');
        }

        $reportRows = [];
        foreach ($students as $student) {
            $regNumber = $student['register_number'];
            $studentLogs = $logsByRegister->get($regNumber, collect());
            $packages = $studentLogs->pluck('package_name')->all();

            $capturedApps = $appNameMapper->mapAndFilter($packages);
            $isPhoneActive = count($capturedApps) > 0;

            $reportRows[] = [
                $regNumber,
                $student['student_name'],
                $isPhoneActive ? 'Phone Active' : 'Not Used',
                $isPhoneActive ? implode(', ', $capturedApps) : 'None',
            ];
        }

        $safeStart = str_replace(':', '-', $validated['start_time']);
        $safeEnd = str_replace(':', '-', $validated['end_time']);
        $filename = "usage_report_{$validated['date']}_{$safeStart}_to_{$safeEnd}.xlsx";

        return Excel::download(new UsageReportExport($reportRows), $filename);
    }
}

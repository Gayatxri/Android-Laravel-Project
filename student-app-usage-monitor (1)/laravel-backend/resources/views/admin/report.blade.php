<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student App Usage Report</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 32px 16px;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: #f1f5f9;
            color: #0f172a;
        }
        .container {
            max-width: 620px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 28px;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
        }
        h1 {
            margin: 0 0 6px;
            font-size: 22px;
            color: #0f172a;
        }
        .subtitle {
            margin: 0 0 24px;
            font-size: 14px;
            color: #475569;
        }
        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-error ul {
            margin: 6px 0 0;
            padding-left: 18px;
        }
        .form-group {
            margin-bottom: 18px;
        }
        label {
            display: block;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 6px;
            color: #1e293b;
        }
        .hint {
            display: block;
            font-size: 12px;
            color: #64748b;
            margin-top: 4px;
        }
        input[type="file"],
        input[type="date"],
        input[type="time"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            background: #ffffff;
        }
        .time-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }
        button[type="submit"] {
            width: 100%;
            padding: 12px 16px;
            background: #1d4ed8;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 6px;
        }
        button[type="submit"]:hover {
            background: #1e40af;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Student App Usage Report</h1>
        <p class="subtitle">Upload a class roster (.xlsx) and select a time window to check app activity by Register Number.</p>

        @if ($errors->any())
            <div class="alert-error">
                <strong>Please fix the following errors:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.report.download') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="roster">Student Roster (.xlsx)</label>
                <input type="file" id="roster" name="roster" accept=".xlsx,.xls,.csv" required>
                <span class="hint">Required columns: <strong>Reg Number</strong> and <strong>Student Name</strong>.</span>
            </div>

            <div class="form-group">
                <label for="date">Date</label>
                <input type="date" id="date" name="date" value="{{ old('date', now()->format('Y-m-d')) }}" required>
            </div>

            <div class="time-row">
                <div class="form-group">
                    <label for="start_time">Start Time</label>
                    <input type="time" id="start_time" name="start_time" value="{{ old('start_time', '09:00') }}" required>
                </div>

                <div class="form-group">
                    <label for="end_time" >End Time</label>
                    <input type="time" id="end_time" name="end_time" value="{{ old('end_time', '12:00') }}" required>
                </div>
            </div>

            <button type="submit">Download Excel Report (.xlsx)</button>
        </form>
    </div>
</body>
</html>

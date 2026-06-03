<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student Information Management System')</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, Arial, sans-serif;
            background: #f3f6fb;
            color: #1f2937;
        }
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(180deg, #eef2ff 0%, #f8fafc 100%);
        }
        .page-shell {
            max-width: 1080px;
            margin: 0 auto;
            padding: 28px 20px 40px;
        }
        header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
        }
        header h1 {
            margin: 0;
            font-size: clamp(1.7rem, 2vw, 2.4rem);
            letter-spacing: -0.03em;
            color: #111827;
        }
        header p {
            margin: 6px 0 0;
            color: #475569;
        }
        .panel {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.06);
            padding: 26px;
        }
        .button,
        .button-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 18px;
            border-radius: 999px;
            border: 1px solid transparent;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: transform 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
        }
        .button {
            background: #4338ca;
            color: #ffffff;
            box-shadow: 0 12px 24px rgba(67, 56, 202, 0.18);
        }
        .button:hover {
            transform: translateY(-1px);
            background: #4f46e5;
        }
        .button-secondary {
            background: #f8fafc;
            color: #334155;
            border-color: #cbd5e1;
        }
        .button-secondary:hover {
            background: #e2e8f0;
        }
        .status {
            margin-bottom: 18px;
            padding: 14px 18px;
            border-radius: 14px;
            background: #ecfdf5;
            color: #0f766e;
            border: 1px solid #d1fae5;
        }
        .form-grid {
            display: grid;
            gap: 18px;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        }
        label {
            display: block;
            font-size: 0.96rem;
            margin-bottom: 8px;
            color: #334155;
            font-weight: 600;
        }
        input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 14px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #0f172a;
            font-size: 1rem;
        }
        input:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.12);
            background: #ffffff;
        }
        .help-text {
            margin: 8px 0 0;
            color: #ef4444;
            font-size: 0.92rem;
        }
        .table-scroll {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
            min-width: 680px;
        }
        th,
        td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        th {
            color: #475569;
            font-size: 0.95rem;
        }
        td {
            color: #1f2937;
            vertical-align: middle;
        }
        tr:hover td {
            background: #f8fafc;
        }
        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .actions form {
            margin: 0;
        }
        .danger {
            background: #fee2e2;
            color: #b91c1c;
            border-color: #fca5a5;
        }
        .danger:hover {
            background: #fecaca;
        }
        .section-title {
            margin-top: 0;
            font-size: 1.15rem;
            color: #0f172a;
        }
        .form-actions {
            margin-top: 18px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }
    </style>
</head>
<body>
    <div class="page-shell">
        <header>
            <div>
                <h1>Student Information Management</h1>
                <p>Manage students quickly with a clean and simple interface.</p>
            </div>
            <div>@yield('header-actions')</div>
        </header>
        @if(session('success'))
            <div class="status">{{ session('success') }}</div>
        @endif

        <div class="panel">
            @yield('content')
        </div>
    </div>
</body>
</html>

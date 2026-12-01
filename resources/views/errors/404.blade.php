<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman atau Data Tidak Ditemukan</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: #eef2f6;
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .error-card {
            max-width: 500px;
            width: 100%;
            background: #ffffff;
            padding: 36px 30px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
            border-top: 5px solid #dc2626;
            text-align: center;
        }
        h1 {
            font-size: 64px;
            margin: 0;
            color: #dc2626;
            line-height: 1;
        }
        h3 {
            margin: 12px 0 8px;
            font-size: 20px;
            color: #0f172a;
        }
        p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
            margin: 0;
        }
        .pesan-khusus {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            margin: 16px 0 0;
        }
        .actions {
            margin-top: 22px;
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .btn {
            display: inline-block;
            padding: 10px 18px;
            background: #1e293b;
            color: #ffffff;
            text-decoration: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
        }
        .btn.secondary {
            background: #ffffff;
            color: #1e293b;
            border: 1px solid #cbd5e1;
        }
    </style>
</head>
<body>
    <div class="error-card">
        <h1>404</h1>
        <h3>Oops! Data atau Halaman Tidak Ditemukan</h3>

        @if (isset($exception) && $exception->getMessage())
            <div class="pesan-khusus">
                Detail: {{ $exception->getMessage() }}
            </div>
        @else
            <p>Alamat URL atau data yang kamu cari tidak tersedia di dalam sistem.</p>
        @endif

        <div class="actions">
            <a href="{{ url('/inventaris') }}" class="btn">&laquo; Kembali ke Inventaris</a>
            <a href="{{ url('/laporan') }}" class="btn secondary">Buka Laporan Kas</a>
        </div>
    </div>
</body>
</html>

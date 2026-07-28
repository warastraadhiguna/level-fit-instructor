<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title . ' | ' . config('app.name') : config('app.name') }}</title>
    @livewireStyles
    <style>
        :root {
            --bg:#f6f7f9; --panel:#fff; --text:#111827; --muted:#6b7280;
            --border:#e5e7eb; --primary:#111827; --success:#16a34a; --danger:#dc2626;
        }
        * { box-sizing:border-box; }
        body { margin:0; font-family:Inter,ui-sans-serif,system-ui,sans-serif; background:var(--bg); color:var(--text); }
        .page { width:calc(100% - 32px); max-width:1100px; margin:0 auto; padding:28px 0 40px; }
        .card { background:var(--panel); border:1px solid var(--border); border-radius:10px; box-shadow:0 1px 2px rgba(15,23,42,.04); }
        .btn { display:inline-flex; align-items:center; justify-content:center; min-height:44px; padding:0 16px; border:0; border-radius:7px; background:var(--primary); color:#fff; font-weight:700; cursor:pointer; text-decoration:none; }
        .btn-success { background:var(--success); }
        .btn-danger { background:var(--danger); }
        .btn-small { min-height:32px; font-size:12px; padding:0 10px; }
        .input { width:100%; height:46px; border:1px solid var(--border); border-radius:7px; padding:0 14px; font-size:18px; }
        .muted { color:var(--muted); }
        .qr-dialog { border:0; border-radius:10px; padding:20px; box-shadow:0 20px 60px rgba(0,0,0,.3); }
        .qr-dialog::backdrop { background:rgba(17,24,39,.7); }
        @media (max-width:700px) {
            .page { width:calc(100% - 20px); }
            .check-in-form { grid-template-columns:1fr !important; }
        }
    </style>
</head>
<body>
    {{ $slot }}
    @livewireScripts
</body>
</html>

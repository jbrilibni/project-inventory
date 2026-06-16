<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Login') | ZiePinjam</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            background: #0f172a;
            color: #1e293b;
        }

        .auth-left {
            flex: 1;
            background: linear-gradient(135deg, #1a56db 0%, #1e40af 50%, #1e3a8a 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px;
            position: relative;
            overflow: hidden;
        }

        .auth-left::before {
            content: '';
            position: absolute;
            width: 500px; height: 500px;
            border-radius: 50%;
            background: rgba(255,255,255,.04);
            top: -100px; right: -100px;
        }

        .auth-left::after {
            content: '';
            position: absolute;
            width: 350px; height: 350px;
            border-radius: 50%;
            background: rgba(255,255,255,.04);
            bottom: -80px; left: -80px;
        }

        .auth-brand {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 48px;
        }

        .auth-brand-icon {
            width: 52px; height: 52px;
            background: rgba(255,255,255,.15);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            color: #fff;
            backdrop-filter: blur(10px);
        }

        .auth-brand-name { color: #fff; font-size: 24px; font-weight: 800; }
        .auth-brand-sub  { color: rgba(255,255,255,.6); font-size: 12px; }

        .auth-headline { color: #fff; font-size: 36px; font-weight: 800; line-height: 1.2; margin-bottom: 16px; z-index: 1; }
        .auth-sub      { color: rgba(255,255,255,.65); font-size: 15px; line-height: 1.7; z-index: 1; max-width: 380px; }

        .auth-features { margin-top: 40px; z-index: 1; }

        .auth-feature {
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255,255,255,.8);
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 14px;
        }

        .auth-feature i {
            width: 32px; height: 32px;
            background: rgba(255,255,255,.15);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .auth-right {
            width: 480px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 50px;
        }

        .auth-form { width: 100%; }

        .auth-form-title { font-size: 26px; font-weight: 800; color: #0f172a; margin-bottom: 6px; }
        .auth-form-sub   { font-size: 14px; color: #64748b; margin-bottom: 32px; }

        .form-group { margin-bottom: 20px; }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 7px;
        }

        .input-wrap { position: relative; }

        .input-icon {
            position: absolute;
            left: 14px; top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 16px;
            pointer-events: none;
        }

        .form-control {
            width: 100%;
            padding: 11px 14px 11px 42px;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
            color: #1e293b;
            background: #f8fafc;
            outline: none;
            transition: all .2s;
        }

        .form-control:focus {
            border-color: #1a56db;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(26,86,219,.12);
        }

        .form-control.is-invalid { border-color: #dc2626; }
        .invalid-feedback { color: #dc2626; font-size: 12px; margin-top: 5px; display: block; }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-submit {
            width: 100%;
            padding: 12px;
            background: #1a56db;
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all .2s;
            margin-top: 8px;
            font-family: inherit;
        }

        .btn-submit:hover { background: #1341a8; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(26,86,219,.3); }

        .auth-link {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: #64748b;
        }

        .auth-link a { color: #1a56db; font-weight: 600; text-decoration: none; }
        .auth-link a:hover { text-decoration: underline; }

        @media (max-width: 900px) {
            .auth-left { display: none; }
            .auth-right { width: 100%; }
        }
    </style>
</head>
<body>
    <div class="auth-left">
        <div class="auth-brand">
            <div class="auth-brand-icon"><i class="bi bi-box-seam-fill"></i></div>
            <div>
                <div class="auth-brand-name">ZiePinjam</div>
                <div class="auth-brand-sub">Sistem Peminjaman Barang</div>
            </div>
        </div>
        <h1 class="auth-headline">Kelola Inventaris<br>Lebih Efisien</h1>
        <p class="auth-sub">Platform manajemen peminjaman barang yang modern, cepat, dan mudah digunakan oleh seluruh tim Anda.</p>
        <div class="auth-features">
            <div class="auth-feature"><i class="bi bi-box-seam"></i> Manajemen stok barang real-time</div>
            <div class="auth-feature"><i class="bi bi-arrow-left-right"></i> Peminjaman & pengembalian otomatis</div>
            <div class="auth-feature"><i class="bi bi-speedometer2"></i> Dashboard statistik lengkap</div>
            <div class="auth-feature"><i class="bi bi-people-fill"></i> Multi-user dengan kontrol akses</div>
        </div>
    </div>

    <div class="auth-right">
        @yield('content')
    </div>
</body>
</html>

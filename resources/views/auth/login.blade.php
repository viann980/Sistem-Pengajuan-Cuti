<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E-Leave System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            background: #f8fafc;
        }
        .login-left {
            width: 50%;
            background: linear-gradient(135deg, #1e1b4b 0%, #4338ca 50%, #7c3aed 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px;
            position: relative;
            overflow: hidden;
        }
        .login-left::before {
            content: '';
            position: absolute;
            top: -150px; right: -150px;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: rgba(255,255,255,0.05);
        }
        .login-left::after {
            content: '';
            position: absolute;
            bottom: -100px; left: -100px;
            width: 300px; height: 300px;
            border-radius: 50%;
            background: rgba(255,255,255,0.05);
        }
        .left-content { position: relative; z-index: 1; text-align: center; color: white; }
        .left-logo {
            width: 80px; height: 80px;
            background: rgba(255,255,255,0.15);
            border-radius: 24px;
            display: flex; align-items: center; justify-content: center;
            font-size: 36px;
            margin: 0 auto 32px;
            backdrop-filter: blur(10px);
        }
        .left-content h1 { font-size: 36px; font-weight: 800; margin-bottom: 16px; }
        .left-content p { font-size: 16px; color: rgba(255,255,255,0.7); max-width: 320px; line-height: 1.7; }
        .features { margin-top: 48px; display: flex; flex-direction: column; gap: 16px; text-align: left; }
        .feature-item { display: flex; align-items: center; gap: 14px; }
        .feature-icon { width: 40px; height: 40px; background: rgba(255,255,255,0.1); border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .feature-text .title { font-size: 14px; font-weight: 600; }
        .feature-text .desc { font-size: 12px; color: rgba(255,255,255,0.6); }

        .login-right {
            width: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px;
        }
        .login-box { width: 100%; max-width: 420px; }
        .login-box h2 { font-size: 28px; font-weight: 800; color: #1e293b; margin-bottom: 8px; }
        .login-box .subtitle { font-size: 15px; color: #64748b; margin-bottom: 36px; }
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 8px; }
        .input-wrapper { position: relative; }
        .input-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #9ca3af; }
        .form-control {
            width: 100%; padding: 12px 14px 12px 42px;
            border: 1.5px solid #e5e7eb;
            border-radius: 12px;
            font-size: 15px;
            font-family: inherit;
            outline: none;
            transition: all 0.2s;
            background: #f9fafb;
        }
        .form-control:focus { border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99,102,241,0.1); background: white; }
        .form-control.is-invalid { border-color: #ef4444; }
        .alert-error { background: #fef2f2; color: #991b1b; padding: 12px 16px; border-radius: 10px; font-size: 14px; margin-bottom: 20px; border: 1px solid #fecaca; display: flex; align-items: center; gap: 8px; }
        .btn-login {
            width: 100%; padding: 14px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white; border: none;
            border-radius: 12px;
            font-size: 15px; font-weight: 700;
            cursor: pointer; font-family: inherit;
            transition: all 0.2s;
        }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(99,102,241,0.4); }
        .demo-accounts { margin-top: 32px; padding: 20px; background: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0; }
        .demo-accounts h3 { font-size: 13px; font-weight: 700; color: #374151; margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.5px; }
        .demo-account { display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid #e5e7eb; }
        .demo-account:last-child { border-bottom: none; }
        .demo-role { font-size: 12px; font-weight: 600; color: #374151; }
        .demo-email { font-size: 12px; color: #6b7280; }
        .copy-btn { font-size: 11px; padding: 3px 8px; background: #e0e7ff; color: #4338ca; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; }
        .copy-btn:hover { background: #c7d2fe; }
        .remember { display: flex; align-items: center; gap: 8px; margin-bottom: 20px; }
        .remember input { width: 16px; height: 16px; accent-color: #6366f1; }
        .remember label { font-size: 14px; color: #374151; }
    </style>
</head>
<body>
    <div class="login-left">
        <div class="left-content">
            <div class="left-logo"><i class="fas fa-calendar-check"></i></div>
            <h1>E-Leave System</h1>
            <p>Sistem pengajuan cuti karyawan yang mudah, cepat, dan transparan.</p>
            <div class="features">
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-check-double"></i></div>
                    <div class="feature-text">
                        <div class="title">Approval Bertingkat</div>
                        <div class="desc">Atasan → HRD untuk jaminan kepatuhan</div>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-calendar-alt"></i></div>
                    <div class="feature-text">
                        <div class="title">Kalender Tim</div>
                        <div class="desc">Lihat siapa yang sedang cuti hari ini</div>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-file-pdf"></i></div>
                    <div class="feature-text">
                        <div class="title">Cetak Surat Cuti</div>
                        <div class="desc">Download surat resmi setelah disetujui</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="login-right">
        <div class="login-box">
            <h2>Selamat Datang 👋</h2>
            <p class="subtitle">Masuk ke akun Anda untuk melanjutkan</p>

            @if($errors->any())
            <div class="alert-error">
                <i class="fas fa-exclamation-circle"></i>
                {{ $errors->first() }}
            </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <div class="input-wrapper">
                        <i class="fas fa-envelope input-icon"></i>
                        <input type="email" name="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                               placeholder="email@perusahaan.com" value="{{ old('email') }}" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>
                <div class="remember">
                    <input type="checkbox" name="remember" id="remember">
                    <label for="remember">Ingat saya</label>
                </div>
                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> Masuk ke Sistem
                </button>
            </form>

            <div class="demo-accounts">
                <h3>🔑 Akun Demo</h3>
                <div class="demo-account">
                    <div><div class="demo-role">Admin/HRD</div><div class="demo-email">admin@eleave.com</div></div>
                    <button class="copy-btn" onclick="fillLogin('admin@eleave.com')">Gunakan</button>
                </div>
                <div class="demo-account">
                    <div><div class="demo-role">HRD Staff</div><div class="demo-email">hrd@eleave.com</div></div>
                    <button class="copy-btn" onclick="fillLogin('hrd@eleave.com')">Gunakan</button>
                </div>
                <div class="demo-account">
                    <div><div class="demo-role">Manager</div><div class="demo-email">manager@eleave.com</div></div>
                    <button class="copy-btn" onclick="fillLogin('manager@eleave.com')">Gunakan</button>
                </div>
                <div class="demo-account">
                    <div><div class="demo-role">Karyawan</div><div class="demo-email">employee@eleave.com</div></div>
                    <button class="copy-btn" onclick="fillLogin('employee@eleave.com')">Gunakan</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function fillLogin(email) {
            document.querySelector('input[name="email"]').value = email;
            document.querySelector('input[name="password"]').value = 'password';
        }
    </script>
</body>
</html>

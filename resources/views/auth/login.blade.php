<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $systemName = \App\Models\SystemSetting::getValue('system_name', config('app.name', 'PCM Inventory'));
        $systemLogo = \App\Models\SystemSetting::getValue('system_logo');
    @endphp
    <title>{{ $systemName }} – Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { color-scheme: dark light; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; min-height: 100vh; background: radial-gradient(circle at top left, rgba(14,165,164,.2), transparent 22%), radial-gradient(circle at 80% 10%, rgba(59,130,246,.18), transparent 18%), linear-gradient(180deg, #06111f 0%, #0d1b33 100%); display: flex; align-items: center; justify-content: center; padding: 24px; color: #e2e8f0; overflow-x: hidden; }
        body::before { content: ''; position: absolute; inset: 0; background: linear-gradient(135deg, rgba(255,255,255,.08), transparent 35%); pointer-events: none; }
        .login-wrapper { position: relative; z-index: 1; width: 100%; max-width: 1100px; }
        .login-grid { display: grid; grid-template-columns: 1.2fr .9fr; gap: 32px; align-items: stretch; }
        .login-panel, .login-aside { background: rgba(15,23,42,.94); border: 1px solid rgba(255,255,255,.08); border-radius: 28px; box-shadow: 0 28px 80px rgba(0,0,0,.3); overflow: hidden; }
        .login-aside { padding: 36px 28px; display: flex; flex-direction: column; justify-content: space-between; }
        .brand-panel { display: grid; gap: 20px; }
        .brand-panel .system-logo { width: 72px; height: 72px; margin-bottom: 8px; }
        .brand-panel h2 { font-size: 32px; color: #fff; margin-bottom: 0; line-height: 1.05; }
        .brand-panel p { color: #94a3b8; line-height: 1.7; font-size: 15px; }
        .feature-list { display: grid; gap: 14px; margin-top: 16px; }
        .feature-item { display: flex; gap: 14px; align-items: flex-start; padding: 18px 18px; border-radius: 20px; background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.08); }
        .feature-icon { width: 44px; height: 44px; border-radius: 14px; display: grid; place-items: center; background: rgba(14,165,164,.14); color: #67e8f9; }
        .feature-copy h3 { margin: 0 0 6px; font-size: 15px; color: #fff; }
        .feature-copy p { margin: 0; color: #cbd5e1; font-size: 13px; line-height: 1.6; }
        .login-panel { padding: 42px 36px; }
        .login-panel .logo-section { display: flex; align-items: center; gap: 18px; margin-bottom: 34px; }
        .login-panel .logo-section .system-logo { width: 60px; height: 60px; margin: 0; }
        .login-panel .logo-section h1 { font-size: 28px; line-height: 1.1; margin: 0; color: #f8fbff; }
        .login-panel .logo-section p { margin: 4px 0 0; color: #94a3b8; font-size: 14px; }
        .login-panel .login-form { display: grid; gap: 18px; }
        .login-panel .alert { border-radius: 16px; }
        .form-group { display: grid; gap: 10px; }
        label { font-size: 12px; color: #94a3b8; text-transform: uppercase; letter-spacing: .4px; }
        .form-input { background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.12); border-radius: 14px; padding: 14px 16px; color: #f8fbff; font-size: 14px; }
        .form-input:focus { border-color: rgba(14,165,164,.65); background: rgba(14,165,164,.08); box-shadow: 0 0 0 3px rgba(14,165,164,.1); }
        .remember-group { justify-content: space-between; align-items: center; gap: 10px; }
        .remember-group label { font-size: 13px; color: #cbd5e1; }
        .btn-login { background: linear-gradient(135deg, #22d3ee, #0ea5a4); box-shadow: 0 12px 24px rgba(14,165,164,.24); border-radius: 16px; padding: 15px 18px; font-size: 15px; }
        .btn-login:hover { transform: translateY(-1px); }
        .footer-text { margin-top: 26px; color: #7c8a9d; font-size: 13px; text-align: center; }
        @media(max-width: 960px) { .login-grid { grid-template-columns: 1fr; } .login-aside { order: 2; } }
        @media(max-width: 720px) { .login-panel, .login-aside { border-radius: 22px; } .login-panel { padding: 28px 24px; } }
        @media(max-width: 520px) { body { padding: 14px; } .login-panel { padding: 24px 18px; } .brand-panel h2 { font-size: 28px; } .login-panel .logo-section h1 { font-size: 24px; } }
    </style>
</head>
<body>
<div class="login-wrapper">
    <div class="login-grid">
        <aside class="login-aside">
            <div class="brand-panel">
                @if($systemLogo)
                <img src="{{ $systemLogo }}" alt="{{ $systemName }}" class="system-logo">
                @endif
                <h2>{{ $systemName }}</h2>
                <p>Securely manage sales, inventory, and receipt printing for your stationery and computer store.</p>
            </div>

            <div class="feature-list">
                <div class="feature-item">
                    <div class="feature-icon">💳</div>
                    <div class="feature-copy">
                        <h3>Fast Checkout</h3>
                        <p>Complete purchases quickly with POS confirmation and receipt preview.</p>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">📦</div>
                    <div class="feature-copy">
                        <h3>Inventory Visibility</h3>
                        <p>See stock updates instantly and avoid overselling items.</p>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">🔍</div>
                    <div class="feature-copy">
                        <h3>Easy Product Search</h3>
                        <p>Scan barcodes or search SKU names with a responsive product catalog.</p>
                    </div>
                </div>
            </div>
        </aside>

        <main class="login-panel">
            <div class="logo-section">
                @if($systemLogo)
                    <img src="{{ $systemLogo }}" alt="{{ $systemName }}" class="system-logo">
                @else
                    <div class="logo-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                @endif
                <div>
                    <h1>{{ $systemName }}</h1>
                    <p>Login to manage sales, stock, and reports faster.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('login') }}" class="login-form">
            @csrf

            @php
                use App\Models\SystemSetting;
                use Carbon\Carbon;
                $installedAt = Carbon::parse(SystemSetting::getValue('system_installed_at', now()->toDateString()));
                $expiryDays = (int) SystemSetting::getValue('system_expiry_days', 365);
                $expiryDate = $installedAt->copy()->addDays($expiryDays);
                $daysLeft = (int) now()->diffInDays($expiryDate, false);
                $systemExpired = $daysLeft <= 0;
            @endphp

            @if($systemExpired)
                <div class="alert alert-danger">
                    <strong>License Expired</strong>
                    <p>System license has expired. Only Super-Admin can log in.</p>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="Enter username" required autofocus class="form-input">
                @error('username')<span class="field-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter password" required class="form-input">
                @error('password')<span class="field-error">{{ $message }}</span>@enderror
            </div>

            <div class="remember-group">
                <input type="checkbox" id="remember" name="remember" class="remember-check">
                <label for="remember">Remember me</label>
            </div>

            <button type="submit" class="btn-login">Sign In</button>
        </form>

        <p class="footer-text">© {{ date('Y') }} {{ $systemName }} — built for stationery and computer retailers.</p>
    </main>
</div>
</body>
</html>

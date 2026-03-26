{{-- <div>
    {{-- <h2>Add New User</h2>
<a href="{{ route('user.index') }}">← Back</a> --}}
    {{-- @if($errors->any())
    <ul style="color:red">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif --}}
{{-- @if($errors->any())
    <ul style="color:red">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

   <form action="/signin" method="POST">
    @csrf
    <input type="email" name="email" placeholder="Email"><br><br>
    <input type="password" name="password" placeholder="Password"><br><br>
    <button type="submit">Login</button>
   </form>
</div> --}} 

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign In</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Merriweather:wght@700&display=swap" rel="stylesheet">
<style>
    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

    :root {
        --bg: #f4f6f9;
        --white: #ffffff;
        --primary: #1a56db;
        --primary-hover: #1648c4;
        --primary-light: #eff4ff;
        --text-dark: #111827;
        --text-mid: #374151;
        --text-muted: #6b7280;
        --border: #e5e7eb;
        --input-bg: #f9fafb;
        --input-focus: #1a56db;
        --error-bg: #fef2f2;
        --error-border: #fecaca;
        --error-text: #b91c1c;
        --success-bg: #f0fdf4;
        --success-border: #bbf7d0;
        --success-text: #15803d;
        --shadow: 0 1px 3px rgba(0,0,0,0.08), 0 8px 32px rgba(0,0,0,0.06);
        --radius: 10px;
    }

    body {
        background: var(--bg);
        font-family: 'Inter', sans-serif;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px 16px;
    }

    /* Subtle background pattern */
    body::before {
        content: '';
        position: fixed; inset: 0;
        background-image: radial-gradient(circle, #d1d5db 1px, transparent 1px);
        background-size: 28px 28px;
        opacity: 0.4;
        pointer-events: none;
    }

    .wrapper {
        width: 100%;
        max-width: 440px;
        position: relative;
        animation: fadeUp 0.5s ease forwards;
        opacity: 0; transform: translateY(16px);
    }

    @keyframes fadeUp {
        to { opacity: 1; transform: translateY(0); }
    }

    /* Brand bar at top */
    .brand {
        text-align: center;
        margin-bottom: 24px;
    }

    .brand-logo {
        display: inline-flex; align-items: center; justify-content: center;
        width: 48px; height: 48px;
        background: var(--primary);
        border-radius: 12px;
        margin-bottom: 12px;
    }

    .brand-logo svg {
        width: 24px; height: 24px; fill: none;
        stroke: #fff; stroke-width: 2;
        stroke-linecap: round; stroke-linejoin: round;
    }

    .brand-name {
        font-family: 'Merriweather', serif;
        font-size: 18px;
        font-weight: 700;
        color: var(--text-dark);
        letter-spacing: -0.3px;
    }

    /* Card */
    .card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 40px 40px 36px;
        box-shadow: var(--shadow);
    }

    .card-header {
        margin-bottom: 28px;
        border-bottom: 1px solid var(--border);
        padding-bottom: 20px;
    }

    .card-header h1 {
        font-family: 'Merriweather', serif;
        font-size: 22px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 6px;
        letter-spacing: -0.3px;
    }

    .card-header p {
        font-size: 14px;
        color: var(--text-muted);
        font-weight: 400;
        line-height: 1.5;
    }

    /* Alerts */
    .alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        border-radius: var(--radius);
        padding: 12px 14px;
        margin-bottom: 20px;
        font-size: 13.5px;
        line-height: 1.5;
    }

    .alert-icon {
        flex-shrink: 0;
        width: 18px; height: 18px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 11px; font-weight: 700; margin-top: 1px;
    }

    .alert-error {
        background: var(--error-bg);
        border: 1px solid var(--error-border);
        color: var(--error-text);
    }
    .alert-error .alert-icon {
        background: var(--error-text); color: #fff;
    }
    .alert-error ul { list-style: none; }
    .alert-error li { padding: 2px 0; }

    .alert-success {
        background: var(--success-bg);
        border: 1px solid var(--success-border);
        color: var(--success-text);
    }
    .alert-success .alert-icon {
        background: var(--success-text); color: #fff;
    }

    /* Form */
    .form-group {
        margin-bottom: 18px;
    }

    label {
        display: block;
        font-size: 13px;
        font-weight: 500;
        color: var(--text-mid);
        margin-bottom: 6px;
        letter-spacing: 0.1px;
    }

    .required {
        color: #ef4444;
        margin-left: 2px;
    }

    .input-wrap {
        position: relative;
    }

    .input-wrap svg {
        position: absolute;
        left: 13px; top: 50%; transform: translateY(-50%);
        width: 16px; height: 16px;
        stroke: var(--text-muted); fill: none;
        stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
        pointer-events: none;
        transition: stroke 0.2s ease;
    }

    input {
        width: 100%;
        background: var(--input-bg);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 11px 14px 11px 40px;
        color: var(--text-dark);
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        font-weight: 400;
        outline: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        -webkit-appearance: none;
    }

    input::placeholder {
        color: #9ca3af;
        font-weight: 300;
    }

    input:focus {
        border-color: var(--input-focus);
        background: #fff;
        box-shadow: 0 0 0 3px rgba(26,86,219,0.1);
    }

    input:focus + svg,
    .input-wrap:focus-within svg {
        stroke: var(--primary);
    }

    /* Forgot password */
    .form-group-password {
        margin-bottom: 24px;
    }

    .label-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 6px;
    }

    .forgot-link {
        font-size: 12.5px;
        color: var(--primary);
        text-decoration: none;
        font-weight: 500;
        transition: color 0.2s ease;
    }
    .forgot-link:hover { color: var(--primary-hover); text-decoration: underline; }

    /* Divider */
    .divider {
        display: flex; align-items: center; gap: 12px;
        margin: 4px 0 22px;
    }
    .divider::before, .divider::after {
        content: ''; flex: 1; height: 1px; background: var(--border);
    }
    .divider span {
        font-size: 11.5px; color: var(--text-muted);
        letter-spacing: 0.5px; white-space: nowrap;
    }

    /* Submit */
    .btn-submit {
        width: 100%;
        padding: 12px 20px;
        background: var(--primary);
        color: #fff;
        border: none;
        border-radius: var(--radius);
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        letter-spacing: 0.2px;
        display: flex; align-items: center; justify-content: center; gap: 8px;
        transition: background 0.2s ease, box-shadow 0.2s ease, transform 0.15s ease;
        box-shadow: 0 1px 3px rgba(26,86,219,0.3), 0 4px 12px rgba(26,86,219,0.2);
    }

    .btn-submit:hover {
        background: var(--primary-hover);
        box-shadow: 0 2px 6px rgba(26,86,219,0.35), 0 6px 16px rgba(26,86,219,0.25);
        transform: translateY(-1px);
    }

    .btn-submit:active {
        transform: translateY(0);
        box-shadow: 0 1px 3px rgba(26,86,219,0.2);
    }

    .btn-submit svg {
        width: 15px; height: 15px;
        stroke: #fff; fill: none;
        stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round;
        transition: transform 0.2s ease;
    }
    .btn-submit:hover svg { transform: translateX(3px); }

    /* Footer */
    .card-footer {
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid var(--border);
        text-align: center;
        font-size: 13.5px;
        color: var(--text-muted);
    }

    .card-footer a {
        color: var(--primary);
        text-decoration: none;
        font-weight: 500;
        transition: color 0.2s ease;
    }
    .card-footer a:hover { color: var(--primary-hover); text-decoration: underline; }

    /* Bottom note */
    .security-note {
        display: flex; align-items: center; justify-content: center; gap: 6px;
        margin-top: 16px;
        font-size: 12px; color: var(--text-muted);
    }
    .security-note svg {
        width: 13px; height: 13px;
        stroke: var(--text-muted); fill: none;
        stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
        flex-shrink: 0;
    }

    @media (max-width: 480px) {
        .card { padding: 28px 24px 24px; }
    }
</style>
</head>
<body>

<div class="wrapper">

    <!-- Brand -->
    <div class="brand">
        <div class="brand-logo">
            <svg viewBox="0 0 24 24">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                <circle cx="12" cy="7" r="4"/>
            </svg>
        </div>
        <div class="brand-name">UserPortal</div>
    </div>

    <!-- Card -->
    <div class="card">

        <div class="card-header">
            <h1>Sign</h1>
            <p>Enter your account details.</p>
        </div>

        {{-- Error Messages --}}
        @if($errors->any())
        <div class="alert alert-error">
            <div class="alert-icon">!</div>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- Success Message --}}
        @if(session('success'))
        <div class="alert alert-success">
            <div class="alert-icon">✓</div>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        <form action="/signin" method="POST" autocomplete="on">
            @csrf

            <!-- Email -->
            <div class="form-group">
                <label for="email">
                    Email address <span class="required">*</span>
                </label>
                <div class="input-wrap">
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="email"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        required
                    >
                    <svg viewBox="0 0 24 24">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                        <polyline points="22,6 12,13 2,6"/>
                    </svg>
                </div>
            </div>

            <!-- Password -->
            <div class="form-group form-group-password">
                <div class="label-row">
                    <label for="password">
                        Password <span class="required">*</span>
                    </label>
                    <a href="/forgot-password" class="forgot-link">Forgot password?</a>
                </div>
                <div class="input-wrap">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        required
                    >
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                </div>
            </div>

            <div class="divider">
                <span>Secure Sign In</span>
            </div>

            <button type="submit" class="btn-submit">
                Sign In
                <svg viewBox="0 0 24 24">
                    <line x1="5" y1="12" x2="19" y2="12"/>
                    <polyline points="12 5 19 12 12 19"/>
                </svg>
            </button>
        </form>

        <div class="card-footer">
            Don't have an account? <a href="/signup">Create one here</a>
        </div>

    </div>

    <div class="security-note">
        <svg viewBox="0 0 24 24">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
        </svg>
        Protected by 256-bit SSL encryption
    </div>

</div>

</body>
</html>

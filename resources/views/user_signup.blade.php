{{-- <div>
        @if($errors->any())
    <ul style="color:red">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

    <form action="/signup" method="POST">
        @csrf
        <input type="text" name="firstName" placeholder="First Name"><br><br>
        <input type="text" name="lastName" placeholder="Last Name"><br><br>
        <input type="email" name="email" placeholder="Email"><br><br>
        <input type="text" name="userName" placeholder="Username"><br><br>
        <input type="password" name="password" placeholder="Password"><br><br>
        <input type="password" name="confirmPassword" placeholder="Confirm Password"><br><br>
        <button type="submit">Signup</button>
    </form>
</div> --}}
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign Up</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

    :root {
        --bg: #0a0a0f;
        --card: #13131a;
        --accent: #ff6b35;
        --accent-hover: #ff4500;
        --gold: #e8c97e;
        --text: #f0ede8;
        --muted: #7a7880;
        --input-bg: #1a1a24;
        --input-border: rgba(255,255,255,0.08);
        --input-focus: rgba(255,107,53,0.4);
        --error: #ff4d6d;
        --success: #4ade80;
        --border: rgba(255,255,255,0.07);
    }

    body {
        background: var(--bg);
        color: var(--text);
        font-family: 'DM Sans', sans-serif;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 16px;
        position: relative;
        overflow-x: hidden;
    }

    .bg-blob {
        position: fixed;
        border-radius: 50%;
        filter: blur(90px);
        opacity: 0.15;
        pointer-events: none;
    }
    .blob1 { width: 500px; height: 500px; background: radial-gradient(#ff6b35, #ff2d55); top: -150px; left: -150px; }
    .blob2 { width: 400px; height: 400px; background: radial-gradient(#e8c97e, #f7c59f); bottom: -100px; right: -100px; }

    .grid-bg {
        position: fixed; inset: 0;
        background-image:
            linear-gradient(rgba(255,255,255,0.02) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255,255,255,0.02) 1px, transparent 1px);
        background-size: 60px 60px;
        pointer-events: none;
    }

    /* Card */
    .card {
        position: relative;
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 24px;
        padding: 48px 44px;
        width: 100%;
        max-width: 500px;
        box-shadow: 0 40px 80px rgba(0,0,0,0.6), inset 0 1px 0 rgba(255,255,255,0.05);
        animation: slideUp 0.7s cubic-bezier(0.16,1,0.3,1) forwards;
        opacity: 0; transform: translateY(30px);
    }

    @keyframes slideUp {
        to { opacity: 1; transform: translateY(0); }
    }

    .corner-dot {
        position: absolute; width: 5px; height: 5px;
        border-radius: 50%; background: var(--accent); opacity: 0.4;
    }
    .tl { top: 18px; left: 18px; }
    .tr { top: 18px; right: 18px; }
    .bl { bottom: 18px; left: 18px; }
    .br { bottom: 18px; right: 18px; }

    /* Header */
    .header {
        text-align: center;
        margin-bottom: 36px;
        animation: fadeIn 0.5s ease forwards; animation-delay: 0.2s; opacity: 0;
    }

    @keyframes fadeIn { to { opacity: 1; } }

    .logo {
        display: inline-flex; align-items: center; justify-content: center;
        width: 60px; height: 60px;
        background: linear-gradient(135deg, var(--accent), var(--gold));
        border-radius: 16px; font-size: 26px; margin-bottom: 20px;
        box-shadow: 0 8px 28px rgba(255,107,53,0.35);
    }

    .badge {
        display: inline-block;
        background: rgba(255,107,53,0.1);
        border: 1px solid rgba(255,107,53,0.2);
        color: var(--accent); font-size: 10px; font-weight: 500;
        letter-spacing: 2px; text-transform: uppercase;
        padding: 4px 12px; border-radius: 100px; margin-bottom: 14px;
    }

    h1 {
        font-family: 'Playfair Display', serif;
        font-size: 30px; font-weight: 700;
        background: linear-gradient(135deg, #f0ede8 0%, var(--gold) 100%);
        -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        background-clip: text; margin-bottom: 8px;
    }

    .subtitle {
        color: var(--muted); font-size: 14px; font-weight: 300;
    }

    /* Alerts */
    .alert-errors {
        background: rgba(255,77,109,0.08);
        border: 1px solid rgba(255,77,109,0.25);
        border-radius: 12px; padding: 14px 18px; margin-bottom: 24px;
        animation: fadeIn 0.4s ease forwards;
    }
    .alert-errors ul { list-style: none; }
    .alert-errors li {
        color: var(--error); font-size: 13px; padding: 3px 0;
        display: flex; align-items: center; gap: 8px;
    }
    .alert-errors li::before { content: '⚠'; font-size: 12px; }

    .alert-success {
        background: rgba(74,222,128,0.08);
        border: 1px solid rgba(74,222,128,0.25);
        border-radius: 12px; padding: 14px 18px; margin-bottom: 24px;
        color: var(--success); font-size: 13px;
        display: flex; align-items: center; gap: 8px;
        animation: fadeIn 0.4s ease forwards;
    }
    .alert-success::before { content: '✓'; font-size: 14px; font-weight: 700; }

    /* Form */
    .form-row {
        display: grid; grid-template-columns: 1fr 1fr; gap: 14px;
        margin-bottom: 14px;
    }

    .form-group {
        display: flex; flex-direction: column; gap: 7px;
        margin-bottom: 14px;
        animation: fadeIn 0.5s ease forwards; opacity: 0;
    }
    .form-group:nth-child(1) { animation-delay: 0.3s; }
    .form-group:nth-child(2) { animation-delay: 0.35s; }
    .form-group:nth-child(3) { animation-delay: 0.4s; }
    .form-group:nth-child(4) { animation-delay: 0.45s; }
    .form-group:nth-child(5) { animation-delay: 0.5s; }
    .form-group:nth-child(6) { animation-delay: 0.55s; }

    .form-row .form-group { margin-bottom: 0; }

    label {
        font-size: 12px; font-weight: 500;
        color: var(--muted); letter-spacing: 0.5px; text-transform: uppercase;
    }

    .input-wrap {
        position: relative; display: flex; align-items: center;
    }

    .input-icon {
        position: absolute; left: 14px;
        font-size: 15px; opacity: 0.4; pointer-events: none;
        transition: opacity 0.2s ease;
    }

    input {
        width: 100%;
        background: var(--input-bg);
        border: 1px solid var(--input-border);
        border-radius: 12px;
        padding: 13px 14px 13px 42px;
        color: var(--text);
        font-family: 'DM Sans', sans-serif;
        font-size: 14px; font-weight: 400;
        outline: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    }

    input::placeholder { color: var(--muted); font-weight: 300; }

    input:focus {
        border-color: var(--input-focus);
        box-shadow: 0 0 0 3px rgba(255,107,53,0.1);
        background: #1e1e2a;
    }

    input:focus + .input-icon,
    .input-wrap:focus-within .input-icon { opacity: 0.8; }

    /* Divider */
    .divider {
        display: flex; align-items: center; gap: 12px;
        margin: 6px 0 20px;
        animation: fadeIn 0.5s ease forwards; animation-delay: 0.56s; opacity: 0;
    }
    .divider::before, .divider::after {
        content: ''; flex: 1; height: 1px; background: var(--border);
    }
    .divider span { font-size: 11px; color: var(--muted); letter-spacing: 1.5px; text-transform: uppercase; }

    /* Submit button */
    .btn-submit {
        width: 100%; padding: 15px;
        background: linear-gradient(135deg, var(--accent) 0%, var(--accent-hover) 100%);
        color: #fff; border: none; border-radius: 14px;
        font-family: 'DM Sans', sans-serif;
        font-size: 15px; font-weight: 600; letter-spacing: 0.3px;
        cursor: pointer;
        box-shadow: 0 4px 20px rgba(255,107,53,0.35);
        transition: all 0.25s cubic-bezier(0.34,1.56,0.64,1);
        display: flex; align-items: center; justify-content: center; gap: 8px;
        animation: fadeIn 0.5s ease forwards; animation-delay: 0.65s; opacity: 0;
    }
    .btn-submit:hover {
        transform: translateY(-2px); box-shadow: 0 8px 32px rgba(255,107,53,0.5);
    }
    .btn-submit:active { transform: translateY(0) scale(0.98); }
    .btn-submit .arrow { transition: transform 0.2s ease; }
    .btn-submit:hover .arrow { transform: translateX(4px); }

    /* Footer */
    .footer {
        text-align: center; margin-top: 24px;
        font-size: 13px; color: var(--muted);
        animation: fadeIn 0.5s ease forwards; animation-delay: 0.7s; opacity: 0;
    }
    .footer a {
        color: var(--gold); text-decoration: none; font-weight: 500;
        transition: color 0.2s ease;
    }
    .footer a:hover { color: var(--accent); }

    @media (max-width: 480px) {
        .card { padding: 36px 24px; }
        .form-row { grid-template-columns: 1fr; }
        h1 { font-size: 26px; }
    }
</style>
</head>
<body>

<div class="grid-bg"></div>
<div class="bg-blob blob1"></div>
<div class="bg-blob blob2"></div>

<div class="card">
    <div class="corner-dot tl"></div>
    <div class="corner-dot tr"></div>
    <div class="corner-dot bl"></div>
    <div class="corner-dot br"></div>

    <div class="header">
        <div class="logo">✦</div>
        <div class="badge">New Account</div>
        <h1>Create Account</h1>
        <p class="subtitle">Fill in your details</p>
    </div>

    {{-- Error Messages --}}
    @if($errors->any())
    <div class="alert-errors">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Success Message --}}
    @if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
    @endif

    <form action="/signup" method="POST">
        @csrf

        {{-- First & Last Name Row --}}
        <div class="form-row">
            <div class="form-group">
                <label for="firstName">First Name</label>
                <div class="input-wrap">
                    <span class="input-icon">👤</span>
                    <input type="text" id="firstName" name="firstName"
                        placeholder="firstname" value="{{ old('firstName') }}">
                </div>
            </div>
            <div class="form-group">
                <label for="lastName">Last Name</label>
                <div class="input-wrap">
                    <span class="input-icon">👤</span>
                    <input type="text" id="lastName" name="lastName"
                           placeholder="lastname" value="{{ old('lastName') }}">
                </div>
            </div>
        </div>

        {{-- Gender --}}
        <div class="form-group">
            <label for="gender">Gender</label>
            <div class="input-wrap">
                <span class="input-icon">⚥</span>
                <input type="text" id="gender" name="gender"
                       placeholder="male / female / other" value="{{ old('gender') }}">
            </div>
        </div>

        {{-- Email --}}
        <div class="form-group">
            <label for="email">Email Address</label>
            <div class="input-wrap">
                <span class="input-icon">✉</span>
                <input type="email" id="email" name="email"
                       placeholder="email" value="{{ old('email') }}">
            </div>
        </div>

        {{-- Username --}}
        <div class="form-group">
            <label for="userName">Username</label>
            <div class="input-wrap">
                <span class="input-icon">@</span>
                <input type="text" id="userName" name="userName"
                       placeholder="username" value="{{ old('userName') }}">
            </div>
        </div>

        <div class="divider"><span>Security</span></div>

        {{-- Password Row --}}
        <div class="form-row">
            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrap">
                    <span class="input-icon">🔒</span>
                    <input type="password" id="password" name="password" placeholder="Min 6 chars">
                </div>
            </div>
            <div class="form-group">
                <label for="confirmPassword">Confirm</label>
                <div class="input-wrap">
                    <span class="input-icon">🔒</span>
                    <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Repeat password">
                </div>
            </div>
        </div>

        <button type="submit" class="btn-submit">
            Create Account <span class="arrow">→</span>
        </button>
    </form>

    <div class="footer">
        Already have an account? <a href="/login">Login here</a>
    </div>
</div>

</body>
</html>
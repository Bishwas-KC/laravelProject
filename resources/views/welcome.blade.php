{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Welcome</title>
</head>
<body>
    <h1>Welcome to the User Login and Signup System</h1>
    <a href="/login">Login</a>
    <br><br>
    <a href="/signup">Signup</a>
</body>
</html> --}}
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">
<title>Welcome</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

    :root {
        --bg: #0a0a0f;
        --card: #13131a;
        --accent1: #ff6b35;
        --accent2: #f7c59f;
        --gold: #e8c97e;
        --text: #f0ede8;
        --muted: #7a7880;
        --border: rgba(255,255,255,0.07);
    }

    body {
        background-color: #7a7880
        color: var(--text);
        font-family: 'DM Sans', sans-serif;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
    }

    /* Animated background blobs */
    .bg-blob {
        position: fixed;
        border-radius: 50%;
        filter: blur(80px);
        opacity: 0.18;
        animation: float 8s ease-in-out infinite;
        pointer-events: none;
    }
    .blob1 {
        width: 500px; height: 500px;
        background: radial-gradient(circle, #ff6b35, #ff2d55);
        top: -100px; left: -100px;
        animation-delay: 0s;
    }
    .blob2 {
        width: 400px; height: 400px;
        background: radial-gradient(circle, #f7c59f, #e8c97e);
        bottom: -80px; right: -80px;
        animation-delay: 3s;
    }
    .blob3 {
        width: 300px; height: 300px;
        background: radial-gradient(circle, #7b61ff, #4facfe);
        top: 50%; left: 50%;
        transform: translate(-50%, -50%);
        animation-delay: 5s;
        opacity: 0.1;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px) scale(1); }
        50% { transform: translateY(-30px) scale(1.05); }
    }

    /* Grid lines background */
    .grid-bg {
        position: fixed;
        inset: 0;
        background-image:
            linear-gradient(rgba(255,255,255,0.025) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255,255,255,0.025) 1px, transparent 1px);
        background-size: 60px 60px;
        pointer-events: none;
    }

    /* Main card */
    .card {
        position: relative;
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 24px;
        padding: 60px 56px;
        max-width: 480px;
        width: 90%;
        text-align: center;
        backdrop-filter: blur(20px);
        box-shadow:
            0 0 0 1px rgba(255,107,53,0.1),
            0 40px 80px rgba(0,0,0,0.6),
            inset 0 1px 0 rgba(255,255,255,0.06);
        animation: slideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        opacity: 0;
        transform: translateY(40px);
    }

    @keyframes slideUp {
        to { opacity: 1; transform: translateY(0); }
    }

    /* Logo / Icon */
    .logo-wrap {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 72px; height: 72px;
        background: linear-gradient(135deg, var(--accent1), var(--gold));
        border-radius: 20px;
        margin-bottom: 32px;
        font-size: 32px;
        box-shadow: 0 8px 32px rgba(255, 107, 53, 0.35);
        animation: pulse 3s ease-in-out infinite;
        animation-delay: 0.8s;
    }

    @keyframes pulse {
        0%, 100% { box-shadow: 0 8px 32px rgba(255, 107, 53, 0.35); }
        50% { box-shadow: 0 8px 48px rgba(255, 107, 53, 0.6); }
    }

    /* Badge */
    .badge {
        display: inline-block;
        background: rgba(255,107,53,0.12);
        border: 1px solid rgba(255,107,53,0.25);
        color: var(--accent1);
        font-size: 11px;
        font-weight: 500;
        letter-spacing: 2px;
        text-transform: uppercase;
        padding: 5px 14px;
        border-radius: 100px;
        margin-bottom: 20px;
        animation: fadeIn 0.6s ease forwards;
        animation-delay: 0.4s;
        opacity: 0;
    }

    @keyframes fadeIn {
        to { opacity: 1; }
    }

    /* Heading */
    h1 {
        font-family: 'Playfair Display', serif;
        font-size: 38px;
        font-weight: 900;
        line-height: 1.15;
        margin-bottom: 14px;
        background: linear-gradient(135deg, #f0ede8 0%, var(--gold) 60%, var(--accent1) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation: fadeIn 0.6s ease forwards;
        animation-delay: 0.5s;
        opacity: 0;
    }

    p.subtitle {
        color: var(--muted);
        font-size: 15px;
        font-weight: 300;
        line-height: 1.7;
        margin-bottom: 44px;
        animation: fadeIn 0.6s ease forwards;
        animation-delay: 0.6s;
        opacity: 0;
    }

    /* Divider */
    .divider {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 28px;
        animation: fadeIn 0.6s ease forwards;
        animation-delay: 0.65s;
        opacity: 0;
    }
    .divider::before, .divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: var(--border);
    }
    .divider span {
        font-size: 11px;
        color: var(--muted);
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    /* Buttons */
    .btn-group {
        display: flex;
        flex-direction: column;
        gap: 14px;
        animation: fadeIn 0.6s ease forwards;
        animation-delay: 0.7s;
        opacity: 0;
    }

    .btn {
        display: block;
        padding: 16px 28px;
        border-radius: 14px;
        font-family: 'DM Sans', sans-serif;
        font-size: 15px;
        font-weight: 500;
        text-decoration: none;
        letter-spacing: 0.3px;
        transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
        position: relative;
        overflow: hidden;
    }

    .btn::after {
        content: '';
        position: absolute;
        inset: 0;
        background: rgba(255,255,255,0);
        transition: background 0.2s ease;
    }
    .btn:hover::after {
        background: rgba(255,255,255,0.05);
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--accent1) 0%, #ff4500 100%);
        color: #fff;
        box-shadow: 0 4px 20px rgba(255, 107, 53, 0.4);
    }
    .btn-primary:hover {
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 8px 32px rgba(255, 107, 53, 0.55);
    }
    .btn-primary:active {
        transform: translateY(0) scale(0.99);
    }

    .btn-secondary {
        background: transparent;
        color: var(--text);
        border: 1px solid var(--border);
    }
    .btn-secondary:hover {
        transform: translateY(-3px) scale(1.02);
        border-color: rgba(232, 201, 126, 0.4);
        color: var(--gold);
        box-shadow: 0 8px 24px rgba(0,0,0,0.3);
    }

    /* Arrow icon */
    .btn span {
        margin-left: 8px;
        display: inline-block;
        transition: transform 0.2s ease;
    }
    .btn:hover span {
        transform: translateX(4px);
    }

    /* Footer text */
    .footer-text {
        margin-top: 36px;
        font-size: 12px;
        color: var(--muted);
        animation: fadeIn 0.6s ease forwards;
        animation-delay: 0.8s;
        opacity: 0;
    }

    /* Decorative corner dots */
    .corner-dot {
        position: absolute;
        width: 6px; height: 6px;
        border-radius: 50%;
        background: var(--accent1);
        opacity: 0.5;
    }
    .corner-dot.tl { top: 20px; left: 20px; }
    .corner-dot.tr { top: 20px; right: 20px; }
    .corner-dot.bl { bottom: 20px; left: 20px; }
    .corner-dot.br { bottom: 20px; right: 20px; }
</style>
</head>
<body>

<div class="grid-bg"></div>
<div class="bg-blob blob1"></div>
<div class="bg-blob blob2"></div>
<div class="bg-blob blob3"></div>

<div class="card">
    <div class="corner-dot tl"></div>
    <div class="corner-dot tr"></div>
    <div class="corner-dot bl"></div>
    <div class="corner-dot br"></div>

    <div class="logo-wrap">👤</div>

    <div class="badge">User Portal</div>

    <h1>Welcome Back</h1>

    <p class="subtitle">
        Login or create a new account.
    </p>

    <div class="divider"><span>Get Started</span></div>

    <div class="btn-group">
        <a href="/login" class="btn btn-primary">
            Login <span>→</span>
        </a>
        <a href="/signup" class="btn btn-secondary">
            Create New Account <span>→</span>
        </a>
    </div>

    <p class="footer-text">Secure · Fast · Reliable</p>
</div>

</body>
</html>
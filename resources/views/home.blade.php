{{-- <div>
    <h1>Welcome to the Home Page</h1>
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

    <p>You are logged in!</p>
</div> --}}
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Merriweather:wght@700&display=swap" rel="stylesheet">
<style>
    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

    :root {
        --bg: #f4f6f9;
        --white: #ffffff;
        --primary: #1a56db;
        --primary-hover: #1648c4;
        --primary-light: #eff4ff;
        --primary-border: #c7d7fd;
        --text-dark: #111827;
        --text-mid: #374151;
        --text-muted: #6b7280;
        --border: #e5e7eb;
        --shadow-sm: 0 1px 3px rgba(0,0,0,0.07), 0 4px 12px rgba(0,0,0,0.04);
        --shadow-md: 0 1px 3px rgba(0,0,0,0.08), 0 8px 32px rgba(0,0,0,0.06);
        --radius: 12px;
        --success: #15803d;
        --success-bg: #f0fdf4;
        --success-border: #bbf7d0;
        --error: #b91c1c;
        --error-bg: #fef2f2;
        --error-border: #fecaca;
    }

    body {
        background: var(--bg);
        font-family: 'Inter', sans-serif;
        min-height: 100vh;
        color: var(--text-dark);
    }

    body::before {
        content: '';
        position: fixed; inset: 0;
        background-image: radial-gradient(circle, #d1d5db 1px, transparent 1px);
        background-size: 28px 28px;
        opacity: 0.35;
        pointer-events: none;
        z-index: 0;
    }

    /* ── TOPBAR ── */
    .topbar {
        position: sticky; top: 0; z-index: 100;
        background: var(--white);
        border-bottom: 1px solid var(--border);
        box-shadow: 0 1px 4px rgba(0,0,0,0.06);
        padding: 0 32px;
        height: 60px;
        display: flex; align-items: center; justify-content: space-between;
    }

    .topbar-left {
        display: flex; align-items: center; gap: 10px;
    }

    .topbar-logo {
        width: 34px; height: 34px;
        background: var(--primary);
        border-radius: 9px;
        display: flex; align-items: center; justify-content: center;
    }

    .topbar-logo svg {
        width: 18px; height: 18px;
        stroke: #fff; fill: none;
        stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    }

    .topbar-brand {
        font-family: 'Merriweather', serif;
        font-size: 15px; font-weight: 700;
        color: var(--text-dark); letter-spacing: -0.2px;
    }

    .topbar-right {
        display: flex; align-items: center; gap: 16px;
    }

    .topbar-user {
        display: flex; align-items: center; gap: 9px;
        font-size: 13.5px; color: var(--text-mid); font-weight: 500;
    }

    .avatar {
        width: 32px; height: 32px;
        background: var(--primary-light);
        border: 1px solid var(--primary-border);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 13px; font-weight: 600; color: var(--primary);
    }

    .btn-logout {
        display: flex; align-items: center; gap: 6px;
        padding: 7px 14px;
        background: transparent;
        border: 1px solid var(--border);
        border-radius: 8px;
        font-family: 'Inter', sans-serif;
        font-size: 13px; font-weight: 500;
        color: var(--text-muted);
        cursor: pointer; text-decoration: none;
        transition: all 0.2s ease;
    }
    .btn-logout svg {
        width: 14px; height: 14px;
        stroke: currentColor; fill: none;
        stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    }
    .btn-logout:hover {
        border-color: #fca5a5; color: #dc2626; background: #fef2f2;
    }

    /* ── MAIN CONTENT ── */
    .main {
        position: relative; z-index: 1;
        max-width: 960px;
        margin: 0 auto;
        padding: 40px 24px 60px;
        animation: fadeUp 0.5s ease forwards;
        opacity: 0; transform: translateY(16px);
    }

    @keyframes fadeUp {
        to { opacity: 1; transform: translateY(0); }
    }

    /* ── ALERTS ── */
    .alert {
        display: flex; align-items: flex-start; gap: 10px;
        border-radius: var(--radius);
        padding: 13px 16px;
        margin-bottom: 24px;
        font-size: 13.5px; line-height: 1.5;
    }
    .alert-icon {
        flex-shrink: 0; width: 18px; height: 18px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 11px; font-weight: 700; margin-top: 1px;
    }
    .alert-error { background: var(--error-bg); border: 1px solid var(--error-border); color: var(--error); }
    .alert-error .alert-icon { background: var(--error); color: #fff; }
    .alert-error ul { list-style: none; }
    .alert-error li { padding: 2px 0; }
    .alert-success { background: var(--success-bg); border: 1px solid var(--success-border); color: var(--success); }
    .alert-success .alert-icon { background: var(--success); color: #fff; }

    /* ── PAGE HEADER ── */
    .page-header {
        display: flex; align-items: flex-start; justify-content: space-between;
        flex-wrap: wrap; gap: 16px;
        margin-bottom: 32px;
    }

    .page-header-left h1 {
        font-family: 'Merriweather', serif;
        font-size: 24px; font-weight: 700;
        color: var(--text-dark); letter-spacing: -0.3px;
        margin-bottom: 5px;
    }

    .page-header-left p {
        font-size: 14px; color: var(--text-muted); font-weight: 400;
    }

    .breadcrumb {
        display: flex; align-items: center; gap: 6px;
        font-size: 12.5px; color: var(--text-muted);
        margin-bottom: 8px;
    }
    .breadcrumb span { color: var(--border); }
    .breadcrumb a { color: var(--primary); text-decoration: none; font-weight: 500; }
    .breadcrumb a:hover { text-decoration: underline; }

    .btn-primary {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 10px 18px;
        background: var(--primary);
        color: #fff; border: none; border-radius: 9px;
        font-family: 'Inter', sans-serif;
        font-size: 13.5px; font-weight: 600;
        cursor: pointer; text-decoration: none;
        box-shadow: 0 1px 3px rgba(26,86,219,0.25), 0 3px 10px rgba(26,86,219,0.15);
        transition: all 0.2s ease;
        white-space: nowrap;
    }
    .btn-primary svg {
        width: 15px; height: 15px;
        stroke: #fff; fill: none;
        stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round;
    }
    .btn-primary:hover {
        background: var(--primary-hover);
        transform: translateY(-1px);
        box-shadow: 0 2px 6px rgba(26,86,219,0.3), 0 6px 16px rgba(26,86,219,0.2);
    }

    /* ── STATS CARDS ── */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 28px;
    }

    .stat-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 20px 22px;
        box-shadow: var(--shadow-sm);
        display: flex; align-items: center; gap: 16px;
        transition: box-shadow 0.2s ease, transform 0.2s ease;
    }
    .stat-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
    }

    .stat-icon {
        width: 44px; height: 44px; flex-shrink: 0;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
    }
    .stat-icon svg {
        width: 20px; height: 20px; fill: none;
        stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    }

    .icon-blue  { background: #eff4ff; } .icon-blue  svg { stroke: #1a56db; }
    .icon-green { background: #f0fdf4; } .icon-green svg { stroke: #16a34a; }
    .icon-amber { background: #fffbeb; } .icon-amber svg { stroke: #d97706; }
    .icon-rose  { background: #fff1f2; } .icon-rose  svg { stroke: #e11d48; }

    .stat-info { flex: 1; min-width: 0; }
    .stat-value {
        font-size: 22px; font-weight: 700;
        color: var(--text-dark); letter-spacing: -0.5px;
        line-height: 1.2;
    }
    .stat-label {
        font-size: 12.5px; color: var(--text-muted);
        font-weight: 400; margin-top: 3px;
    }

    /* ── QUICK ACTIONS ── */
    .section-title {
        font-size: 13px; font-weight: 600;
        color: var(--text-muted); letter-spacing: 0.5px;
        text-transform: uppercase; margin-bottom: 14px;
    }

    .actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 28px;
    }

    .action-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 20px;
        box-shadow: var(--shadow-sm);
        text-decoration: none;
        color: var(--text-dark);
        display: flex; flex-direction: column; gap: 12px;
        transition: all 0.2s ease;
        cursor: pointer;
    }
    .action-card:hover {
        border-color: var(--primary-border);
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
    }
    .action-card:hover .action-arrow { color: var(--primary); }

    .action-icon {
        width: 38px; height: 38px;
        border-radius: 9px;
        display: flex; align-items: center; justify-content: center;
    }
    .action-icon svg {
        width: 18px; height: 18px; fill: none;
        stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    }

    .action-title {
        font-size: 14px; font-weight: 600;
        color: var(--text-dark);
    }
    .action-desc {
        font-size: 12.5px; color: var(--text-muted);
        font-weight: 400; line-height: 1.5;
        flex: 1;
    }
    .action-arrow {
        font-size: 16px; color: var(--border);
        transition: color 0.2s ease; align-self: flex-end;
    }

    /* ── INFO PANEL ── */
    .info-panel {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
    }

    .info-panel-header {
        padding: 16px 22px;
        border-bottom: 1px solid var(--border);
        display: flex; align-items: center; justify-content: space-between;
    }
    .info-panel-header h3 {
        font-size: 14px; font-weight: 600; color: var(--text-dark);
    }
    .status-badge {
        display: inline-flex; align-items: center; gap: 5px;
        background: var(--success-bg); border: 1px solid var(--success-border);
        color: var(--success); font-size: 12px; font-weight: 500;
        padding: 3px 10px; border-radius: 100px;
    }
    .status-dot {
        width: 6px; height: 6px; border-radius: 50%; background: var(--success);
    }

    .info-panel-body {
        padding: 22px;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
    }

    .info-item label {
        font-size: 11.5px; font-weight: 500;
        color: var(--text-muted); text-transform: uppercase;
        letter-spacing: 0.5px; display: block; margin-bottom: 5px;
    }
    .info-item p {
        font-size: 14px; font-weight: 500; color: var(--text-dark);
    }

    @media (max-width: 600px) {
        .topbar { padding: 0 16px; }
        .topbar-brand { display: none; }
        .main { padding: 24px 16px 40px; }
        .page-header { flex-direction: column; }
        .stats-grid { grid-template-columns: 1fr 1fr; }
    }
</style>
</head>
<body>

<!-- TOPBAR -->
<nav class="topbar">
    <div class="topbar-left">
        <div class="topbar-logo">
            <svg viewBox="0 0 24 24">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                <circle cx="12" cy="7" r="4"/>
            </svg>
        </div>
        <span class="topbar-brand">UserPortal</span>
    </div>
    <div class="topbar-right">
        <div class="topbar-user">
            <div class="avatar">A</div>
            <span>Admin</span>
        </div>
        <a href="/login" class="btn-logout">
            <svg viewBox="0 0 24 24">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                <polyline points="16 17 21 12 16 7"/>
                <line x1="21" y1="12" x2="9" y2="12"/>
            </svg>
            Logout
        </a>
    </div>
</nav>

<!-- MAIN -->
<main class="main">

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

    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left">
            <div class="breadcrumb">
                {{-- <a href="/">Home</a>
                <span>›</span>
                <span>Dashboard</span> --}}
            </div>
            <h1>Dashboard</h1>
            <p>Overview of User Management System.</p>
        </div>
        <a href="/users/create" class="btn-primary">
            <svg viewBox="0 0 24 24">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Add New User
        </a>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon icon-blue">
                <svg viewBox="0 0 24 24">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
            <div class="stat-info">
                <div class="stat-value">—</div>
                <div class="stat-label">Total Users</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon icon-green">
                <svg viewBox="0 0 24 24">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
            </div>
            <div class="stat-info">
                <div class="stat-value">—</div>
                <div class="stat-label">Active Users</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon icon-amber">
                <svg viewBox="0 0 24 24">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8" y1="2" x2="8" y2="6"/>
                    <line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
            </div>
            <div class="stat-info">
                <div class="stat-value">—</div>
                <div class="stat-label">Added This Month</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon icon-rose">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
            </div>
            <div class="stat-info">
                <div class="stat-value">—</div>
                <div class="stat-label">Inactive Users</div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <p class="section-title"> Actions</p>
    <div class="actions-grid">
        <a href="/users/list" class="action-card">
            <div class="action-icon icon-blue">
                <svg viewBox="0 0 24 24">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
            <div class="action-title">View All Users</div>
            <div class="action-desc">Browse and manage the full list of registered users.</div>
            <div class="action-arrow">→</div>
        </a>
        <a href="/users/create" class="action-card">
            <div class="action-icon icon-green">
                <svg viewBox="0 0 24 24">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="8.5" cy="7" r="4"/>
                    <line x1="20" y1="8" x2="20" y2="14"/>
                    <line x1="23" y1="11" x2="17" y2="11"/>
                </svg>
            </div>
            <div class="action-title">Add New User</div>
            <div class="action-desc">Register a new user with full profile details.</div>
            <div class="action-arrow">→</div>
        </a>
        {{-- <a href="/profile" class="action-card">
            <div class="action-icon icon-amber">
                <svg viewBox="0 0 24 24">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
            </div>
            <div class="action-title">My Profile</div>
            <div class="action-desc">View and update your own account information.</div>
            <div class="action-arrow">→</div>
        </a>
        <a href="/logout" class="action-card">
            <div class="action-icon icon-rose">
                <svg viewBox="0 0 24 24">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
            </div>
            <div class="action-title">Sign Out</div>
            <div class="action-desc">Securely log out of your current session.</div>
            <div class="action-arrow">→</div>
        </a> --}}

          <a href="/enrollments" class="action-card">
            <div class="action-icon icon-green">
                <svg viewBox="0 0 24 24">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="8.5" cy="7" r="4"/>
                    <line x1="20" y1="8" x2="20" y2="14"/>
                    <line x1="23" y1="11" x2="17" y2="11"/>
                </svg>
            </div>
            <div class="action-title">Add  Enrollment</div>
            <div class="action-desc">Enrollment The User</div>
            <div class="action-arrow">→</div>
    
        </a>
         <a href="/grades" class="action-card">
            <div class="action-icon icon-green">
                <svg viewBox="0 0 24 24">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="8.5" cy="7" r="4"/>
                    <line x1="20" y1="8" x2="20" y2="14"/>
                    <line x1="23" y1="11" x2="17" y2="11"/>
                </svg>
            </div>
            <div class="action-title">Add Grade</div>
            <div class="action-desc">Assign Grade</div>
            <div class="action-arrow">→</div>
        </a>
    </div>
    </div>

    

    <!-- Session Info Panel -->
    {{-- <p class="section-title">Session Information</p>
    <div class="info-panel">
        <div class="info-panel-header">
            <h3>Current Session</h3>
            <div class="status-badge">
                <div class="status-dot"></div>
                Active
            </div>
        </div>
        <div class="info-panel-body">
            <div class="info-item">
                <label>Status</label>
                <p>✓ Authenticated</p>
            </div>
            <div class="info-item">
                <label>Access Level</label>
                <p>Administrator</p>
            </div>
            <div class="info-item">
                <label>System</label>
                <p>User Management</p>
            </div>
            <div class="info-item">
                <label>Platform</label>
                <p>Laravel 12 · PHP 8.4</p>
            </div>
        </div>
    </div> --}}

</main>

</body>
</html>
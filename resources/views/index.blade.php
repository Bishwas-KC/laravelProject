<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Users — UserPortal</title>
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
        --border-light: #f3f4f6;
        --shadow-sm: 0 1px 3px rgba(0,0,0,0.07), 0 2px 8px rgba(0,0,0,0.04);
        --shadow-md: 0 1px 3px rgba(0,0,0,0.08), 0 8px 32px rgba(0,0,0,0.06);
        --success: #15803d;
        --success-bg: #f0fdf4;
        --success-border: #bbf7d0;
        --error: #b91c1c;
        --error-bg: #fef2f2;
        --error-border: #fecaca;
        --radius: 12px;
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
        opacity: 0.3;
        pointer-events: none;
        z-index: 0;
    }

    /* ── TOPBAR ── */
    .topbar {
        position: sticky; top: 0; z-index: 100;
        background: var(--white);
        border-bottom: 1px solid var(--border);
        box-shadow: 0 1px 4px rgba(0,0,0,0.05);
        height: 60px;
        display: flex; align-items: center;
        padding: 0 32px;
        justify-content: space-between;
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
        color: var(--text-dark);
    }

    .topbar-right {
        display: flex; align-items: center; gap: 12px;
    }

    .topbar-nav a {
        font-size: 13.5px; color: var(--text-muted);
        text-decoration: none; font-weight: 500;
        padding: 6px 12px; border-radius: 7px;
        transition: all 0.2s ease;
    }

    .topbar-nav a:hover,
    .topbar-nav a.active {
        background: var(--primary-light);
        color: var(--primary);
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

    /* ── MAIN ── */
    .main {
        position: relative; z-index: 1;
        max-width: 1060px;
        margin: 0 auto;
        padding: 36px 24px 60px;
        animation: fadeUp 0.45s ease forwards;
        opacity: 0; transform: translateY(14px);
    }

    @keyframes fadeUp {
        to { opacity: 1; transform: translateY(0); }
    }

    /* ── ALERTS ── */
    .alert {
        display: flex; align-items: center; gap: 10px;
        border-radius: var(--radius);
        padding: 13px 16px;
        margin-bottom: 20px;
        font-size: 13.5px;
    }
    .alert svg {
        width: 16px; height: 16px; flex-shrink: 0;
        fill: none; stroke-width: 2;
        stroke-linecap: round; stroke-linejoin: round;
    }
    .alert-success {
        background: var(--success-bg);
        border: 1px solid var(--success-border);
        color: var(--success);
    }
    .alert-success svg { stroke: var(--success); }
    .alert-error {
        background: var(--error-bg);
        border: 1px solid var(--error-border);
        color: var(--error);
    }
    .alert-error svg { stroke: var(--error); }

    /* ── PAGE HEADER ── */
    .page-header {
        display: flex; align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap; gap: 16px;
        margin-bottom: 28px;
    }

    .breadcrumb {
        display: flex; align-items: center; gap: 6px;
        font-size: 12.5px; color: var(--text-muted);
        margin-bottom: 6px;
    }
    .breadcrumb a {
        color: var(--primary); text-decoration: none; font-weight: 500;
    }
    .breadcrumb a:hover { text-decoration: underline; }
    .breadcrumb span { color: var(--border); font-size: 14px; }

    .page-title {
        font-family: 'Merriweather', serif;
        font-size: 22px; font-weight: 700;
        color: var(--text-dark); letter-spacing: -0.3px;
        margin-bottom: 4px;
    }

    .page-subtitle {
        font-size: 13.5px; color: var(--text-muted); font-weight: 400;
    }

    .btn-add {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 10px 18px;
        background: var(--primary);
        color: #fff; border: none; border-radius: 9px;
        font-family: 'Inter', sans-serif;
        font-size: 13.5px; font-weight: 600;
        text-decoration: none; white-space: nowrap;
        box-shadow: 0 1px 3px rgba(26,86,219,0.25), 0 3px 10px rgba(26,86,219,0.15);
        transition: all 0.2s ease;
    }
    .btn-add svg {
        width: 15px; height: 15px;
        stroke: #fff; fill: none;
        stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round;
    }
    .btn-add:hover {
        background: var(--primary-hover);
        transform: translateY(-1px);
        box-shadow: 0 2px 6px rgba(26,86,219,0.3), 0 6px 16px rgba(26,86,219,0.2);
    }

    /* ── STATS ROW ── */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }

    .stat-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 16px 18px;
        box-shadow: var(--shadow-sm);
        display: flex; align-items: center; gap: 12px;
    }

    .stat-icon {
        width: 38px; height: 38px;
        border-radius: 9px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .stat-icon svg {
        width: 18px; height: 18px; fill: none;
        stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    }
    .si-blue  { background: #eff4ff; } .si-blue  svg { stroke: #1a56db; }
    .si-green { background: #f0fdf4; } .si-green svg { stroke: #16a34a; }
    .si-amber { background: #fffbeb; } .si-amber svg { stroke: #d97706; }
    .si-rose  { background: #fff1f2; } .si-rose  svg { stroke: #e11d48; }

    .stat-info {}
    .stat-val { font-size: 20px; font-weight: 700; color: var(--text-dark); line-height: 1.2; }
    .stat-lbl { font-size: 12px; color: var(--text-muted); margin-top: 2px; }

    /* ── TABLE CARD ── */
    .table-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 14px;
        box-shadow: var(--shadow-md);
        overflow: hidden;
    }

    .table-toolbar {
        padding: 16px 20px;
        border-bottom: 1px solid var(--border);
        display: flex; align-items: center;
        justify-content: space-between; gap: 12px;
        flex-wrap: wrap;
    }

    .table-toolbar-left {
        display: flex; align-items: center; gap: 8px;
    }

    .table-title {
        font-size: 14px; font-weight: 600; color: var(--text-dark);
    }

    .user-count {
        display: inline-flex; align-items: center;
        background: var(--primary-light);
        border: 1px solid var(--primary-border);
        color: var(--primary);
        font-size: 11.5px; font-weight: 600;
        padding: 2px 9px; border-radius: 100px;
    }

    .search-wrap {
        position: relative;
    }
    .search-wrap svg {
        position: absolute; left: 10px; top: 50%;
        transform: translateY(-50%);
        width: 14px; height: 14px;
        stroke: var(--text-muted); fill: none;
        stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
        pointer-events: none;
    }
    .search-input {
        background: var(--bg);
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 8px 12px 8px 32px;
        font-family: 'Inter', sans-serif;
        font-size: 13px; color: var(--text-dark);
        outline: none; width: 220px;
        transition: all 0.2s ease;
    }
    .search-input::placeholder { color: #9ca3af; }
    .search-input:focus {
        border-color: var(--primary);
        background: var(--white);
        box-shadow: 0 0 0 3px rgba(26,86,219,0.08);
    }

    /* ── TABLE ── */
    table {
        width: 100%; border-collapse: collapse;
    }

    thead {
        background: #f9fafb;
        border-bottom: 1px solid var(--border);
    }

    th {
        padding: 11px 18px;
        text-align: left;
        font-size: 11.5px; font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase; letter-spacing: 0.6px;
        white-space: nowrap;
    }

    td {
        padding: 14px 18px;
        font-size: 13.5px;
        border-bottom: 1px solid var(--border-light);
        color: var(--text-mid);
        vertical-align: middle;
    }

    tbody tr:last-child td { border-bottom: none; }

    tbody tr {
        transition: background 0.15s ease;
    }
    tbody tr:hover td { background: #fafbff; }

    /* Avatar */
    .user-cell {
        display: flex; align-items: center; gap: 11px;
    }

    .user-avatar {
        width: 36px; height: 36px;
        border-radius: 50%;
        background: var(--primary-light);
        border: 1px solid var(--primary-border);
        display: flex; align-items: center; justify-content: center;
        font-size: 13px; font-weight: 700; color: var(--primary);
        flex-shrink: 0; text-transform: uppercase;
    }

    .user-name {
        font-size: 14px; font-weight: 600; color: var(--text-dark);
        line-height: 1.3;
    }

    .user-email {
        font-size: 12px; color: var(--text-muted); margin-top: 1px;
    }

    /* Gender badge */
    .badge {
        display: inline-flex; align-items: center; gap: 4px;
        padding: 3px 10px; border-radius: 100px;
        font-size: 12px; font-weight: 500; white-space: nowrap;
    }
    .badge-dot { width: 5px; height: 5px; border-radius: 50%; }

    .badge-male   { background: #eff4ff; color: #1a56db; }
    .badge-male   .badge-dot { background: #1a56db; }
    .badge-female { background: #fdf4ff; color: #9333ea; }
    .badge-female .badge-dot { background: #9333ea; }
    .badge-other  { background: #f0fdf4; color: #16a34a; }
    .badge-other  .badge-dot { background: #16a34a; }

    /* Username */
    .username-tag {
        font-family: 'Courier New', monospace;
        font-size: 12.5px; color: var(--text-muted);
        background: var(--bg);
        border: 1px solid var(--border);
        padding: 3px 8px; border-radius: 6px;
    }

    /* Actions */
    .actions {
        display: flex; align-items: center; gap: 6px;
    }

    .btn-view {
        display: inline-flex; align-items: center; gap: 4px;
        padding: 6px 11px;
        background: var(--bg); color: var(--text-muted);
        border: 1px solid var(--border);
        border-radius: 7px; text-decoration: none;
        font-size: 12.5px; font-weight: 500;
        transition: all 0.2s ease;
    }
    .btn-view:hover {
        background: var(--white); color: var(--text-dark);
        border-color: #d1d5db;
        box-shadow: 0 1px 4px rgba(0,0,0,0.08);
    }

    .btn-edit {
        display: inline-flex; align-items: center; gap: 4px;
        padding: 6px 11px;
        background: var(--primary-light); color: var(--primary);
        border: 1px solid var(--primary-border);
        border-radius: 7px; text-decoration: none;
        font-size: 12.5px; font-weight: 500;
        transition: all 0.2s ease;
    }
    .btn-edit:hover {
        background: var(--primary); color: #fff;
        box-shadow: 0 2px 8px rgba(26,86,219,0.2);
    }

    .btn-delete {
        display: inline-flex; align-items: center; gap: 4px;
        padding: 6px 11px;
        background: #fef2f2; color: #b91c1c;
        border: 1px solid #fecaca;
        border-radius: 7px;
        font-family: 'Inter', sans-serif;
        font-size: 12.5px; font-weight: 500;
        cursor: pointer; transition: all 0.2s ease;
    }
    .btn-delete:hover {
        background: #b91c1c; color: #fff;
        box-shadow: 0 2px 8px rgba(185,28,28,0.2);
    }

    .btn-view svg, .btn-edit svg, .btn-delete svg {
        width: 13px; height: 13px; fill: none;
        stroke: currentColor; stroke-width: 2;
        stroke-linecap: round; stroke-linejoin: round;
    }

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 64px 24px;
    }

    .empty-icon {
        width: 56px; height: 56px;
        background: var(--bg);
        border: 1px solid var(--border);
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 16px;
    }
    .empty-icon svg {
        width: 26px; height: 26px;
        stroke: var(--text-muted); fill: none;
        stroke-width: 1.5; stroke-linecap: round; stroke-linejoin: round;
    }
    .empty-title {
        font-size: 15px; font-weight: 600; color: var(--text-dark);
        margin-bottom: 6px;
    }
    .empty-desc {
        font-size: 13.5px; color: var(--text-muted); margin-bottom: 20px;
    }

    /* Table footer */
    .table-footer {
        padding: 13px 20px;
        border-top: 1px solid var(--border);
        display: flex; align-items: center; justify-content: space-between;
        background: #fafafa;
    }

    .table-footer-info {
        font-size: 12.5px; color: var(--text-muted);
    }

    /* Search filter JS */
    .hidden { display: none; }

    @media (max-width: 768px) {
        .topbar { padding: 0 16px; }
        .topbar-nav { display: none; }
        .main { padding: 20px 14px 40px; }
        .stats-row { grid-template-columns: 1fr 1fr; }
        .search-input { width: 160px; }
        th, td { padding: 11px 12px; }
        .user-email { display: none; }
        .page-header { flex-direction: column; }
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
        <nav class="topbar-nav">
            <a href="/home">Dashboard</a>
            <a href="/users" class="active">Users</a>
        </nav>
        <a href="/logout" class="btn-logout">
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

    {{-- Alerts --}}
    @if(session('success'))
    <div class="alert alert-success">
        <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-error">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        {{ session('error') }}
    </div>
    @endif

    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <div class="breadcrumb">
                <a href="/home">Dashboard</a>
                <span>›</span>
                <span>Users</span>
            </div>
            <h1 class="page-title">User Management</h1>
            <p class="page-subtitle">View, add, edit and delete user accounts.</p>
        </div>
        <a href="{{ route('users.create') }}" class="btn-add">
            
            <svg viewBox="0 0 24 24">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Add New User
        </a>
    </div>

    {{-- Stats --}}
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon si-blue">
                <svg viewBox="0 0 24 24">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
            <div class="stat-info">
                <div class="stat-val">{{ $users->count() }}</div>
                <div class="stat-lbl">Total Users</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon si-green">
                <svg viewBox="0 0 24 24">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
            </div>
            <div class="stat-info">
                <div class="stat-val">{{ $users->where('gender','male')->count() }}</div>
                <div class="stat-lbl">Male</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon si-amber">
                <svg viewBox="0 0 24 24">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
            </div>
            <div class="stat-info">
                <div class="stat-val">{{ $users->where('gender','female')->count() }}</div>
                <div class="stat-lbl">Female</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon si-rose">
                <svg viewBox="0 0 24 24">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
            </div>
            <div class="stat-info">
                <div class="stat-val">{{ $users->where('gender','other')->count() }}</div>
                <div class="stat-lbl">Other</div>
            </div>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="table-card">

        {{-- Toolbar --}}
        <div class="table-toolbar">
            <div class="table-toolbar-left">
                <span class="table-title">All Users</span>
                <span class="user-count">{{ $users->count() }} total</span>
            </div>
            <div class="search-wrap">
                <svg viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input
                    type="text"
                    class="search-input"
                    id="searchInput"
                    placeholder="Search users..."
                    onkeyup="filterTable()"
                >
            </div>
        </div>

        {{-- Table --}}
        <table id="usersTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Gender</th>
                    <th>Username</th>
                    <th>Registered</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $index => $user)
                <tr>
                    <td style="color:var(--text-muted); font-size:13px;">{{ $index + 1 }}</td>
                    <td>
                        <div class="user-cell">
                            <div class="user-avatar">
                                {{ strtoupper(substr($user->firstname, 0, 1)) }}{{ strtoupper(substr($user->lastname, 0, 1)) }}
                            </div>
                            <div>
                                <div class="user-name">{{ $user->firstname }} {{ $user->lastname }}</div>
                                <div class="user-email">{{ $user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge badge-{{ $user->gender }}">
                            <span class="badge-dot"></span>
                            {{ ucfirst($user->gender) }}
                        </span>
                    </td>
                    <td>
                        <span class="username-tag">@{{ $user->username }}</span>
                    </td>
                    <td style="color:var(--text-muted); font-size:13px;">
                        {{ $user->created_at->format('M d, Y') }}
                    </td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('users.show', $user->id) }}" class="btn-view">
                                <svg viewBox="0 0 24 24">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                View
                            </a>
                            <a href="{{ route('users.edit', $user->id) }}" class="btn-edit">
                                <svg viewBox="0 0 24 24">
                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                </svg>
                                Edit
                            </a>
                            <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete {{ $user->firstname }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete">
                                    <svg viewBox="0 0 24 24">
                                        <polyline points="3 6 5 6 21 6"/>
                                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                        <path d="M10 11v6M14 11v6"/>
                                    </svg>
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <div class="empty-icon">
                                <svg viewBox="0 0 24 24">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                    <circle cx="9" cy="7" r="4"/>
                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                </svg>
                            </div>
                            <div class="empty-title">No users found</div>
                            <div class="empty-desc">Get started by adding your first user.</div>
                            <a href="{{ route('users.create') }}" class="btn-add" style="display:inline-flex;">
                                <svg viewBox="0 0 24 24">
                                    <line x1="12" y1="5" x2="12" y2="19"/>
                                    <line x1="5" y1="12" x2="19" y2="12"/>
                                </svg>
                                Add First User
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Table Footer --}}
        @if($users->count() > 0)
        <div class="table-footer">
            <span class="table-footer-info">
                Showing <strong>{{ $users->count() }}</strong> user{{ $users->count() > 1 ? 's' : '' }}
            </span>
            <span class="table-footer-info">UserPortal · Laravel {{ app()->version() }}</span>
        </div>
        @endif

    </div>

</main>

<script>
    // Live search filter
    function filterTable() {
        const input  = document.getElementById('searchInput').value.toLowerCase();
        const rows   = document.querySelectorAll('#usersTable tbody tr');

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(input) ? '' : 'none';
        });
    }
</script>

</body>
</html>
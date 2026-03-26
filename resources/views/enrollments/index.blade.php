<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Enrollments</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Merriweather:wght@700&display=swap" rel="stylesheet">
<style>
    *{margin:0;padding:0;box-sizing:border-box}
    :root{--bg:#f4f6f9;--white:#fff;--primary:#1a56db;--primary-hover:#1648c4;--primary-light:#eff4ff;--primary-border:#c7d7fd;--text-dark:#111827;--text-mid:#374151;--text-muted:#6b7280;--border:#e5e7eb;--border-light:#f3f4f6;--shadow-md:0 1px 3px rgba(0,0,0,.08),0 8px 32px rgba(0,0,0,.06);--radius:12px}
    body{background:var(--bg);font-family:'Inter',sans-serif;min-height:100vh;color:var(--text-dark)}
    body::before{content:'';position:fixed;inset:0;background-image:radial-gradient(circle,#d1d5db 1px,transparent 1px);background-size:28px 28px;opacity:.3;pointer-events:none;z-index:0}
    .topbar{position:sticky;top:0;z-index:100;background:var(--white);border-bottom:1px solid var(--border);box-shadow:0 1px 4px rgba(0,0,0,.05);height:60px;display:flex;align-items:center;padding:0 32px;justify-content:space-between}
    .topbar-left{display:flex;align-items:center;gap:10px}
    .topbar-logo{width:34px;height:34px;background:var(--primary);border-radius:9px;display:flex;align-items:center;justify-content:center}
    .topbar-logo svg{width:18px;height:18px;stroke:#fff;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
    .topbar-brand{font-family:'Merriweather',serif;font-size:15px;font-weight:700;color:var(--text-dark)}
    .topbar-right{display:flex;align-items:center;gap:12px}
    .topbar-nav a{font-size:13.5px;color:var(--text-muted);text-decoration:none;font-weight:500;padding:6px 12px;border-radius:7px;transition:all .2s}
    .topbar-nav a:hover,.topbar-nav a.active{background:var(--primary-light);color:var(--primary)}
    .btn-logout{display:flex;align-items:center;gap:6px;padding:7px 14px;background:transparent;border:1px solid var(--border);border-radius:8px;font-family:'Inter',sans-serif;font-size:13px;font-weight:500;color:var(--text-muted);cursor:pointer;text-decoration:none;transition:all .2s}
    .btn-logout:hover{border-color:#fca5a5;color:#dc2626;background:#fef2f2}
    .btn-logout svg,.topbar-logo svg{stroke-linecap:round;stroke-linejoin:round}
    .main{position:relative;z-index:1;max-width:1060px;margin:0 auto;padding:36px 24px 60px;animation:fadeUp .45s ease forwards;opacity:0;transform:translateY(14px)}
    @keyframes fadeUp{to{opacity:1;transform:translateY(0)}}
    .alert{display:flex;align-items:center;gap:10px;border-radius:var(--radius);padding:13px 16px;margin-bottom:20px;font-size:13.5px}
    .alert svg{width:16px;height:16px;flex-shrink:0;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
    .alert-success{background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d}.alert-success svg{stroke:#15803d}
    .alert-error{background:#fef2f2;border:1px solid #fecaca;color:#b91c1c}.alert-error svg{stroke:#b91c1c}
    .page-header{display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:16px;margin-bottom:28px}
    .breadcrumb{display:flex;align-items:center;gap:6px;font-size:12.5px;color:var(--text-muted);margin-bottom:6px}
    .breadcrumb a{color:var(--primary);text-decoration:none;font-weight:500}
    .page-title{font-family:'Merriweather',serif;font-size:22px;font-weight:700;color:var(--text-dark);letter-spacing:-.3px;margin-bottom:4px}
    .page-subtitle{font-size:13.5px;color:var(--text-muted)}
    .btn-add{display:inline-flex;align-items:center;gap:7px;padding:10px 18px;background:var(--primary);color:#fff;border:none;border-radius:9px;font-family:'Inter',sans-serif;font-size:13.5px;font-weight:600;text-decoration:none;white-space:nowrap;box-shadow:0 1px 3px rgba(26,86,219,.25),0 3px 10px rgba(26,86,219,.15);transition:all .2s}
    .btn-add svg{width:15px;height:15px;stroke:#fff;fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round}
    .btn-add:hover{background:var(--primary-hover);transform:translateY(-1px)}
    .table-card{background:var(--white);border:1px solid var(--border);border-radius:14px;box-shadow:var(--shadow-md);overflow:hidden}
    .table-toolbar{padding:16px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
    .table-title{font-size:14px;font-weight:600;color:var(--text-dark)}
    .enroll-count{display:inline-flex;align-items:center;background:var(--primary-light);border:1px solid var(--primary-border);color:var(--primary);font-size:11.5px;font-weight:600;padding:2px 9px;border-radius:100px;margin-left:8px}
    .search-wrap{position:relative}
    .search-wrap svg{position:absolute;left:10px;top:50%;transform:translateY(-50%);width:14px;height:14px;stroke:var(--text-muted);fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;pointer-events:none}
    .search-input{background:var(--bg);border:1px solid var(--border);border-radius:8px;padding:8px 12px 8px 32px;font-family:'Inter',sans-serif;font-size:13px;color:var(--text-dark);outline:none;width:220px;transition:all .2s}
    .search-input:focus{border-color:var(--primary);background:var(--white);box-shadow:0 0 0 3px rgba(26,86,219,.08)}
    table{width:100%;border-collapse:collapse}
    thead{background:#f9fafb;border-bottom:1px solid var(--border)}
    th{padding:11px 18px;text-align:left;font-size:11.5px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:.6px;white-space:nowrap}
    td{padding:14px 18px;font-size:13.5px;border-bottom:1px solid var(--border-light);color:var(--text-mid);vertical-align:middle}
    tbody tr:last-child td{border-bottom:none}
    tbody tr:hover td{background:#fafbff}
    .user-cell{display:flex;align-items:center;gap:11px}
    .user-avatar{width:34px;height:34px;border-radius:50%;background:var(--primary-light);border:1px solid var(--primary-border);display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:var(--primary);flex-shrink:0;text-transform:uppercase}
    .user-name{font-size:13.5px;font-weight:600;color:var(--text-dark)}
    .user-email{font-size:12px;color:var(--text-muted);margin-top:1px}
    .grade-tag{display:inline-flex;align-items:center;gap:5px;background:var(--primary-light);border:1px solid var(--primary-border);color:var(--primary);font-size:12.5px;font-weight:500;padding:3px 10px;border-radius:7px}
    .status-badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:100px;font-size:12px;font-weight:500}
    .status-dot{width:5px;height:5px;border-radius:50%}
    .badge-active{background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d}.badge-active .status-dot{background:#15803d}
    .badge-completed{background:var(--primary-light);border:1px solid var(--primary-border);color:var(--primary)}.badge-completed .status-dot{background:var(--primary)}
    .badge-dropped{background:#fef2f2;border:1px solid #fecaca;color:#b91c1c}.badge-dropped .status-dot{background:#b91c1c}
    .actions{display:flex;align-items:center;gap:6px}
    .btn-unenroll{display:inline-flex;align-items:center;gap:4px;padding:6px 11px;background:#fef2f2;color:#b91c1c;border:1px solid #fecaca;border-radius:7px;font-family:'Inter',sans-serif;font-size:12.5px;font-weight:500;cursor:pointer;transition:all .2s}
    .btn-unenroll:hover{background:#b91c1c;color:#fff}
    .btn-unenroll svg{width:13px;height:13px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
    .table-footer{padding:13px 20px;border-top:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;background:#fafafa}
    .table-footer-info{font-size:12.5px;color:var(--text-muted)}
    .empty-state{text-align:center;padding:64px 24px}
    .empty-icon{width:56px;height:56px;background:var(--bg);border:1px solid var(--border);border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px}
    .empty-icon svg{width:26px;height:26px;stroke:var(--text-muted);fill:none;stroke-width:1.5;stroke-linecap:round;stroke-linejoin:round}
    .empty-title{font-size:15px;font-weight:600;color:var(--text-dark);margin-bottom:6px}
    .empty-desc{font-size:13.5px;color:var(--text-muted);margin-bottom:20px}
    @media(max-width:768px){.topbar{padding:0 16px}.main{padding:20px 14px 40px}.search-input{width:160px}th,td{padding:11px 12px}.user-email{display:none}}
</style>
</head>
<body>
<nav class="topbar">
    <div class="topbar-left">
        <div class="topbar-logo"><svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
        <span class="topbar-brand">UserPortal</span>
    </div>
    <div class="topbar-right">
        <nav class="topbar-nav">
            <a href="/home">Dashboard</a>
            <a href="/users/create">Users</a>
            <a href="/grades">Grades</a>
            <a href="/enrollments" class="active">Enrollments</a>
        </nav>
        <a href="/login" class="btn-logout">
            <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            Logout
        </a>
    </div>
</nav>
<main class="main">
    @if(session('success'))<div class="alert alert-success"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-error"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>{{ session('error') }}</div>@endif

    <div class="page-header">
        <div>
            {{-- <div class="breadcrumb"><a href="/home">Dashboard</a> › <span>Enrollments</span></div> --}}
            <h1 class="page-title">Enrollments</h1>
            <p class="page-subtitle">Manage which users are enrolled in which grades.</p>
        </div>
        <a href="{{ route('enrollments.create') }}" class="btn-add">
            <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Enroll User
        </a>
    </div>

    <div class="table-card">
        <div class="table-toolbar">
            <div>
                <span class="table-title">All Enrollments</span>
                <span class="enroll-count">{{ $enrollments->count() }} total</span>
            </div>
            <div class="search-wrap">
                <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" class="search-input" placeholder="Search..." onkeyup="filterTable()" id="searchInput">
            </div>
        </div>
        <table id="enrollTable">
            <thead>
                <tr>
                    <th>SN</th>
                    <th>Student</th>
                    <th>Grade</th>
                    <th>Enrolled Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($enrollments as $i => $enrollment)
                <tr>
                    <td style="color:var(--text-muted);font-size:13px">{{ $i + 1 }}</td>
                    <td>
                        <div class="user-cell">
                            <div class="user-avatar">{{ strtoupper(substr($enrollment->user->firstname,0,1)) }}{{ strtoupper(substr($enrollment->user->lastname,0,1)) }}</div>
                            <div>
                                <div class="user-name">{{ $enrollment->user->firstname }} {{ $enrollment->user->lastname }}</div>
                                <div class="user-email">{{ $enrollment->user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="grade-tag">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                            {{ $enrollment->grade->name }} @if($enrollment->grade->section) — {{ $enrollment->grade->section }} @endif
                        </span>
                    </td>
                    <td style="color:var(--text-muted);font-size:13px">{{ $enrollment->enrolled_date->format('M d, Y') }}</td>
                    <td>
                        <span class="status-badge badge-{{ $enrollment->status }}">
                            <span class="status-dot"></span>{{ ucfirst($enrollment->status) }}
                        </span>
                    </td>
                    <td>
                        <div class="actions">
                            <form action="{{ route('enrollments.destroy', $enrollment->id) }}" method="POST"
                                  onsubmit="return confirm('Unenroll {{ $enrollment->user->firstname }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-unenroll">
                                    <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
                                    Unenroll
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6">
                    <div class="empty-state">
                        <div class="empty-icon"><svg viewBox="0 0 24 24"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg></div>
                        <div class="empty-title">No enrollments yet</div>
                        <div class="empty-desc">Start by enrolling a user into a grade.</div>
                        <a href="{{ route('enrollments.create') }}" class="btn-add" style="display:inline-flex">
                            <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            Enroll First User
                        </a>
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
        @if($enrollments->count() > 0)
        <div class="table-footer">
            <span class="table-footer-info">Showing <strong>{{ $enrollments->count() }}</strong> enrollment{{ $enrollments->count() > 1 ? 's' : '' }}</span>
            <span class="table-footer-info">UserPortal</span>
        </div>
        @endif
    </div>
</main>
<script>
function filterTable(){
    const v=document.getElementById('searchInput').value.toLowerCase();
    document.querySelectorAll('#enrollTable tbody tr').forEach(r=>{
        r.style.display=r.textContent.toLowerCase().includes(v)?'':'none';
    });
}
</script>
</body>
</html>
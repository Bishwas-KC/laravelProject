<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Grade</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Merriweather:wght@700&display=swap" rel="stylesheet">
<style>
    *{margin:0;padding:0;box-sizing:border-box}
    :root{--bg:#f4f6f9;--white:#fff;--primary:#1a56db;--primary-hover:#1648c4;--primary-light:#eff4ff;--primary-border:#c7d7fd;--text-dark:#111827;--text-mid:#374151;--text-muted:#6b7280;--border:#e5e7eb;--border-light:#f3f4f6;--shadow-sm:0 1px 3px rgba(0,0,0,.07),0 2px 8px rgba(0,0,0,.04);--shadow-md:0 1px 3px rgba(0,0,0,.08),0 8px 32px rgba(0,0,0,.06);--radius:12px}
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
    .btn-logout svg{width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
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
    .grades-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:18px}
    .grade-card{background:var(--white);border:1px solid var(--border);border-radius:14px;box-shadow:var(--shadow-sm);overflow:hidden;transition:all .2s}
    .grade-card:hover{box-shadow:var(--shadow-md);transform:translateY(-2px)}
    .grade-card-top{padding:20px 20px 16px;border-bottom:1px solid var(--border-light)}
    .grade-header{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:10px}
    .grade-icon{width:42px;height:42px;background:var(--primary-light);border:1px solid var(--primary-border);border-radius:10px;display:flex;align-items:center;justify-content:center}
    .grade-icon svg{width:20px;height:20px;stroke:var(--primary);fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
    .status-badge{display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:100px;font-size:12px;font-weight:500}
    .status-active{background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d}
    .status-inactive{background:#fef2f2;border:1px solid #fecaca;color:#b91c1c}
    .status-dot{width:5px;height:5px;border-radius:50%}
    .status-active .status-dot{background:#15803d}
    .status-inactive .status-dot{background:#b91c1c}
    .grade-name{font-size:16px;font-weight:700;color:var(--text-dark);margin-bottom:3px}
    .grade-section{font-size:13px;color:var(--text-muted)}
    .grade-desc{font-size:13px;color:var(--text-muted);line-height:1.5;margin-top:8px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
    .grade-card-bottom{padding:14px 20px}
    .grade-meta{display:flex;align-items:center;justify-content:space-between;margin-bottom:12px}
    .capacity-info{font-size:12.5px;color:var(--text-muted)}
    .capacity-info strong{color:var(--text-dark)}
    .capacity-bar{height:5px;background:var(--border);border-radius:100px;overflow:hidden;margin-bottom:12px}
    .capacity-fill{height:100%;border-radius:100px;background:var(--primary);transition:width .3s ease}
    .grade-actions{display:flex;gap:8px}
    .btn-sm{display:inline-flex;align-items:center;gap:4px;padding:6px 12px;border-radius:7px;font-family:'Inter',sans-serif;font-size:12.5px;font-weight:500;text-decoration:none;border:none;cursor:pointer;transition:all .2s}
    .btn-sm svg{width:13px;height:13px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
    .btn-students{background:var(--primary-light);color:var(--primary);border:1px solid var(--primary-border)}
    .btn-students:hover{background:var(--primary);color:#fff}
    .btn-edit-sm{background:#fffbeb;color:#d97706;border:1px solid #fde68a}
    .btn-edit-sm:hover{background:#d97706;color:#fff}
    .btn-delete-sm{background:#fef2f2;color:#b91c1c;border:1px solid #fecaca}
    .btn-delete-sm:hover{background:#b91c1c;color:#fff}
    .empty-state{text-align:center;padding:64px 24px;background:var(--white);border:1px solid var(--border);border-radius:14px}
    .empty-icon{width:56px;height:56px;background:var(--bg);border:1px solid var(--border);border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px}
    .empty-icon svg{width:26px;height:26px;stroke:var(--text-muted);fill:none;stroke-width:1.5;stroke-linecap:round;stroke-linejoin:round}
    .empty-title{font-size:15px;font-weight:600;color:var(--text-dark);margin-bottom:6px}
    .empty-desc{font-size:13.5px;color:var(--text-muted);margin-bottom:20px}
    @media(max-width:768px){.topbar{padding:0 16px}.main{padding:20px 14px 40px}.grades-grid{grid-template-columns:1fr}}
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
            <a href="/grades" class="active">Grades</a>
            <a href="/enrollments">Enrollments</a>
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
            {{-- <div class="breadcrumb"><a href="/home">Dashboard</a> › <span>Grades</span></div> --}}
            <h1 class="page-title">Grades</h1>
            <p class="page-subtitle">Manage all grade classes and their capacity.</p>
        </div>
        <a href="{{ route('grades.create') }}" class="btn-add">
            <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Add Grade
        </a>
    </div>

    @if($grades->count() > 0)
    <div class="grades-grid">
        @foreach($grades as $grade)
        @php $percent = $grade->capacity > 0 ? min(100, ($grade->enrolledCount() / $grade->capacity) * 100) : 0; @endphp
        <div class="grade-card">
            <div class="grade-card-top">
                <div class="grade-header">
                    <div class="grade-icon"><svg viewBox="0 0 24 24"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg></div>
                    <span class="status-badge status-{{ $grade->status }}">
                        <span class="status-dot"></span>{{ ucfirst($grade->status) }}
                    </span>
                </div>
                <div class="grade-name">{{ $grade->name }} @if($grade->section) — {{ $grade->section }} @endif</div>
                @if($grade->description)<div class="grade-desc">{{ $grade->description }}</div>@endif
            </div>
            <div class="grade-card-bottom">
                <div class="grade-meta">
                    <span class="capacity-info">
                        <strong>{{ $grade->enrolledCount() }}</strong> / {{ $grade->capacity }} students
                    </span>
                    <span class="capacity-info">{{ round($percent) }}% full</span>
                </div>
                <div class="capacity-bar">
                    <div class="capacity-fill" style="width:{{ $percent }}%; background: {{ $percent >= 90 ? '#dc2626' : ($percent >= 70 ? '#d97706' : '#1a56db') }}"></div>
                </div>
                <div class="grade-actions">
                    <a href="{{ route('grades.students', $grade->id) }}" class="btn-sm btn-students">
                        <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                        Students
                    </a>
                    <a href="{{ route('grades.edit', $grade->id) }}" class="btn-sm btn-edit-sm">
                        <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        Edit
                    </a>
                    <form action="{{ route('grades.destroy', $grade->id) }}" method="POST" onsubmit="return confirm('Delete {{ $grade->name }}?')" style="margin:0">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-sm btn-delete-sm">
                            <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="empty-state">
        <div class="empty-icon"><svg viewBox="0 0 24 24"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg></div>
        <div class="empty-title">No grades yet</div>
        <div class="empty-desc">Create your first grade to start enrolling students.</div>
        <a href="{{ route('grades.create') }}" class="btn-add" style="display:inline-flex">
            <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Add First Grade
        </a>
    </div>
    @endif
</main>
</body>
</html>

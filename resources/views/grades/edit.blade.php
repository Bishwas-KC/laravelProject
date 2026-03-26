<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Grade</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Merriweather:wght@700&display=swap" rel="stylesheet">
<style>
    *{margin:0;padding:0;box-sizing:border-box}
    body{font-family:'Inter',sans-serif;background:#f4f6f9;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:40px 16px}
    body::before{content:'';position:fixed;inset:0;background-image:radial-gradient(circle,#d1d5db 1px,transparent 1px);background-size:28px 28px;opacity:.35;pointer-events:none}
    .card{background:#fff;border:1px solid #e5e7eb;border-radius:16px;padding:40px;width:100%;max-width:520px;box-shadow:0 8px 32px rgba(0,0,0,.06)}
    .back{display:inline-flex;align-items:center;gap:6px;color:#6b7280;text-decoration:none;font-size:13px;margin-bottom:24px;transition:color .2s}
    .back:hover{color:#1a56db}
    h1{font-family:'Merriweather',serif;font-size:22px;font-weight:700;color:#111827;margin-bottom:6px}
    .subtitle{font-size:13.5px;color:#6b7280;margin-bottom:28px}
    .alert-errors{background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:12px 16px;margin-bottom:20px}
    .alert-errors li{color:#b91c1c;font-size:13px;list-style:none;padding:2px 0}
    .form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px}
    .form-group{margin-bottom:18px}
    label{display:block;font-size:12.5px;font-weight:500;color:#374151;margin-bottom:6px}
    .req{color:#ef4444;margin-left:2px}
    input,select,textarea{width:100%;background:#f9fafb;border:1px solid #e5e7eb;border-radius:9px;padding:11px 14px;color:#111827;font-family:'Inter',sans-serif;font-size:14px;outline:none;transition:all .2s}
    textarea{resize:vertical;min-height:80px}
    input:focus,select:focus,textarea:focus{border-color:#1a56db;background:#fff;box-shadow:0 0 0 3px rgba(26,86,219,.1)}
    .btn-submit{width:100%;padding:13px;background:#1a56db;color:#fff;border:none;border-radius:10px;font-family:'Inter',sans-serif;font-size:14px;font-weight:600;cursor:pointer;box-shadow:0 3px 12px rgba(26,86,219,.3);transition:all .2s}
    .btn-submit:hover{background:#1648c4;transform:translateY(-1px)}
    @media(max-width:480px){.form-row{grid-template-columns:1fr}}
</style>
</head>
<body>
<div class="card">
    <a href="{{ route('grades.index') }}" class="back">← Back to Grades</a>
    <h1>Edit Grade</h1>
    <p class="subtitle">Update details for <strong>{{ $grade->name }}</strong></p>
    @if($errors->any())<div class="alert-errors"><ul>@foreach($errors->all() as $e)<li>⚠ {{ $e }}</li>@endforeach</ul></div>@endif
    <form action="{{ route('grades.update', $grade->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-row">
            <div class="form-group">
                <label>Grade Name <span class="req">*</span></label>
                <input type="text" name="name" value="{{ old('name', $grade->name) }}">
            </div>
            <div class="form-group">
                <label>Section</label>
                <input type="text" name="section" value="{{ old('section', $grade->section) }}">
            </div>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description">{{ old('description', $grade->description) }}</textarea>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Capacity <span class="req">*</span></label>
                <input type="number" name="capacity" value="{{ old('capacity', $grade->capacity) }}" min="1">
            </div>
            <div class="form-group">
                <label>Status <span class="req">*</span></label>
                <select name="status">
                    <option value="active"   {{ old('status',$grade->status)=='active'   ?'selected':'' }}>Active</option>
                    <option value="inactive" {{ old('status',$grade->status)=='inactive' ?'selected':'' }}>Inactive</option>
                </select>
            </div>
        </div>
        <button type="submit" class="btn-submit">Update Grade →</button>
    </form>
</div>
</body>
</html>
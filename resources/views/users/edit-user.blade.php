<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit User</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Merriweather:wght@700&display=swap" rel="stylesheet">
<style>
    *{margin:0;padding:0;box-sizing:border-box}
    body{font-family:'Inter',sans-serif;background:#f4f6f9;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:40px 16px}
    body::before{content:'';position:fixed;inset:0;background-image:radial-gradient(circle,#d1d5db 1px,transparent 1px);background-size:28px 28px;opacity:0.35;pointer-events:none}
    .card{position:relative;background:#fff;border:1px solid #e5e7eb;border-radius:16px;padding:40px;width:100%;max-width:520px;box-shadow:0 8px 32px rgba(0,0,0,0.06)}
    .back{display:inline-flex;align-items:center;gap:6px;color:#6b7280;text-decoration:none;font-size:13px;margin-bottom:24px;transition:color 0.2s}
    .back:hover{color:#1a56db}
    h1{font-family:'Merriweather',serif;font-size:22px;font-weight:700;color:#111827;margin-bottom:6px}
    .subtitle{font-size:13.5px;color:#6b7280;margin-bottom:28px}
    .alert-errors{background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:12px 16px;margin-bottom:20px}
    .alert-errors li{color:#b91c1c;font-size:13px;list-style:none;padding:2px 0}
    .form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px}
    .form-group{margin-bottom:18px}
    label{display:block;font-size:12.5px;font-weight:500;color:#374151;margin-bottom:6px}
    .req{color:#ef4444;margin-left:2px}
    input,select{width:100%;background:#f9fafb;border:1px solid #e5e7eb;border-radius:9px;padding:11px 14px;color:#111827;font-family:'Inter',sans-serif;font-size:14px;outline:none;transition:all 0.2s}
    input:focus,select:focus{border-color:#1a56db;background:#fff;box-shadow:0 0 0 3px rgba(26,86,219,0.1)}
    .hint{font-size:11.5px;color:#9ca3af;margin-top:5px}
    .divider{display:flex;align-items:center;gap:12px;margin:4px 0 20px}
    .divider::before,.divider::after{content:'';flex:1;height:1px;background:#e5e7eb}
    .divider span{font-size:11px;color:#9ca3af;letter-spacing:1px;text-transform:uppercase}
    .btn-submit{width:100%;padding:13px;background:#1a56db;color:#fff;border:none;border-radius:10px;font-family:'Inter',sans-serif;font-size:14px;font-weight:600;cursor:pointer;box-shadow:0 3px 12px rgba(26,86,219,0.3);transition:all 0.2s}
    .btn-submit:hover{background:#1648c4;transform:translateY(-1px)}
</style>
</head>
<body>
<div class="card">
    <a href="{{ route('users.list') }}" class="back">← Back to Users</a>
    <h1>Edit User</h1>
    <p class="subtitle">Update the details for <strong>{{ $user->firstName }} {{ $user->lastName }}</strong></p>

    @if($errors->any())
    <div class="alert-errors">
        <ul>@foreach($errors->all() as $error)<li>⚠ {{ $error }}</li>@endforeach</ul>
    </div>
    @endif

    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-row">
            <div class="form-group">
                <label>First Name <span class="req">*</span></label>
                <input type="text" name="firstName" value="{{ old('firstName', $user->firstName) }}">
            </div>
            <div class="form-group">
                <label>Last Name <span class="req">*</span></label>
                <input type="text" name="lastName" value="{{ old('lastName', $user->lastName) }}">
            </div>
        </div>

        <div class="form-group">
            <label>Gender <span class="req">*</span></label>
            <select name="gender">
                <option value="male"   {{ old('gender',$user->gender)=='male'   ?'selected':'' }}>Male</option>
                <option value="female" {{ old('gender',$user->gender)=='female' ?'selected':'' }}>Female</option>
                <option value="other"  {{ old('gender',$user->gender)=='other'  ?'selected':'' }}>Other</option>
            </select>
        </div>

        <div class="form-group">
            <label>Email Address <span class="req">*</span></label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}">
        </div>

        <div class="form-group">
            <label>Username <span class="req">*</span></label>
            <input type="text" name="userName" value="{{ old('userName', $user->userName) }}">
        </div>

        {{-- <div class="divider"><span>Change Password (optional)</span></div>

        <div class="form-row">
            <div class="form-group">
                <label>New Password</label>
                <input type="password" name="password" placeholder="Leave blank to keep">
                <p class="hint">Leave blank to keep current password</p>
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="password_confirmation" placeholder="Repeat new password">
            </div>
        </div> --}}

        <button type="submit" class="btn-submit">Update User →</button>
    </form>
</div>
</body>
</html>

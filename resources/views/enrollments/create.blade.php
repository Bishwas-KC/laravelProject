<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enroll User</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Merriweather:wght@700&display=swap"
        rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f4f6f9;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 16px
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: radial-gradient(circle, #d1d5db 1px, transparent 1px);
            background-size: 28px 28px;
            opacity: .35;
            pointer-events: none
        }

        .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 40px;
            width: 100%;
            max-width: 520px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, .06)
        }

        .back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #6b7280;
            text-decoration: none;
            font-size: 13px;
            margin-bottom: 24px;
            transition: color .2s
        }

        .back:hover {
            color: #1a56db
        }

        h1 {
            font-family: 'Merriweather', serif;
            font-size: 22px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 6px
        }

        .subtitle {
            font-size: 13.5px;
            color: #6b7280;
            margin-bottom: 28px
        }

        .alert-error-box {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 20px;
            color: #b91c1c;
            font-size: 13px
        }

        .alert-errors li {
            list-style: none;
            padding: 2px 0
        }

        .form-group {
            margin-bottom: 20px
        }

        label {
            display: block;
            font-size: 12.5px;
            font-weight: 500;
            color: #374151;
            margin-bottom: 6px
        }

        .req {
            color: #ef4444;
            margin-left: 2px
        }

        select,
        input,
        textarea {
            width: 100%;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 9px;
            padding: 11px 14px;
            color: #111827;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            outline: none;
            transition: all .2s
        }

        select:focus,
        input:focus,
        textarea:focus {
            border-color: #1a56db;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(26, 86, 219, .1)
        }

        .hint {
            font-size: 11.5px;
            color: #9ca3af;
            margin-top: 5px
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 4px 0 20px
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e5e7eb
        }

        .divider span {
            font-size: 11px;
            color: #9ca3af;
            letter-spacing: 1px;
            text-transform: uppercase
        }

        .btn-submit {
            width: 100%;
            padding: 13px;
            background: #1a56db;
            color: #fff;
            border: none;
            border-radius: 10px;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 3px 12px rgba(26, 86, 219, .3);
            transition: all .2s
        }

        .btn-submit:hover {
            background: #1648c4;
            transform: translateY(-1px)
        }
    </style>
</head>

<body>
    <div class="card">
        <a href="{{ route('enrollments.index') }}" class="back">← Back to Enrollments</a>
        <h1>Enroll User</h1>
        <p class="subtitle">Assign a user to a grade class.</p>

        @if ($errors->any())
            <div class="alert-error-box">
                <ul class="alert-errors">
                    @foreach ($errors->all() as $e)
                        <li>⚠ {{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('error'))
            <div class="alert-error-box">⚠ {{ session('error') }}</div>
        @endif

        <form action="{{ route('enrollments.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Select Student <span class="req">*</span></label>
                <select name="user_id" required id="userSelect" onchange="checkEnrollment()">
                    <option value="">— Choose a student —</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}
                            data-enrolled="{{ $user->enrollments->where('status', 'active')->count() > 0 ? 'yes' : 'no' }}"
                            data-grade="{{ $user->enrollments->where('status', 'active')->first()?->grade?->name ?? '' }}">
                            {{ $user->firstName }} {{ $user->lastName }} ({{ $user->email }})
                            @if ($user->enrollments->where('status', 'active')->count() > 0)
                                — ⚠ Already Enrolled
                            @endif
                        </option>
                    @endforeach
                </select>

                {{-- Warning box shown dynamically --}}
                <div id="enrollWarning"
                    style="
        display:none;
        margin-top:10px;
        background:#fffbeb;
        border:1px solid #fde68a;
        border-radius:9px;
        padding:11px 14px;
        font-size:13px;
        color:#92400e;
    ">
                    ⚠ This student is already enrolled in <strong id="currentGrade"></strong>.
                    Please unenroll them first.
                </div>
            </div>

            {{-- <div class="form-group">
                <label>Select Student <span class="req">*</span></label>
                <select name="user_id" required>
                    <option value="">— Choose a student —</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->firstName }} {{ $user->lastName }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
            </div> --}}

            <div class="form-group">
                <label>Select Grade <span class="req">*</span></label>
                <select name="grade_id" required>
                    <option value="">— Choose a grade —</option>
                    @foreach ($grades as $grade)
                        <option value="{{ $grade->id }}" {{ old('grade_id') == $grade->id ? 'selected' : '' }}>
                            {{ $grade->name }} @if ($grade->section)
                                — {{ $grade->section }}
                            @endif
                            ({{ $grade->enrolledCount() }}/{{ $grade->capacity }} enrolled)
                        </option>
                    @endforeach
                </select>
                <p class="hint">Only active grades are shown. Capacity is shown in brackets.</p>
            </div>

            <div class="divider"><span>Details</span></div>

            <div class="form-group">
                <label>Enrollment Date <span class="req">*</span></label>
                <input type="date" name="enrolled_date" value="{{ old('enrolled_date', now()->toDateString()) }}">
            </div>

            <div class="form-group">
                <label>Notes</label>
                <textarea name="notes" placeholder="Optional notes about this enrollment...">{{ old('notes') }}</textarea>
            </div>

            <button type="submit" class="btn-submit">Enroll Student →</button>
        </form>
    </div>
</body>
<script>
function checkEnrollment() {
    const select  = document.getElementById('userSelect');
    const option  = select.options[select.selectedIndex];
    const warning = document.getElementById('enrollWarning');
    const grade   = document.getElementById('currentGrade');

    if (option.dataset.enrolled === 'yes') {
        grade.textContent = option.dataset.grade;
        warning.style.display = 'block';
    } else {
        warning.style.display = 'none';
    }
}
</script>

</html>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Users List</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family:'Inter',sans-serif; background:#f4f6f9; color:#111827; }
    .topbar { background:#fff; border-bottom:1px solid #e5e7eb; padding:0 32px; height:60px; display:flex; align-items:center; justify-content:space-between; }
    .brand { font-size:16px; font-weight:700; color:#1a56db; }
    .main { max-width:1000px; margin:40px auto; padding:0 24px; }
    .page-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; }
    .page-header h1 { font-size:22px; font-weight:700; }
    .btn-primary { display:inline-flex; align-items:center; gap:6px; padding:10px 18px; background:#1a56db; color:#fff; border-radius:9px; text-decoration:none; font-size:13.5px; font-weight:600; transition:all 0.2s; }
    .btn-primary:hover { background:#1648c4; transform:translateY(-1px); }
    .alert { padding:12px 16px; border-radius:10px; margin-bottom:20px; font-size:13.5px; }
    .alert-success { background:#f0fdf4; border:1px solid #bbf7d0; color:#15803d; }
    .alert-error   { background:#fef2f2; border:1px solid #fecaca; color:#b91c1c; }
    .card { background:#fff; border:1px solid #e5e7eb; border-radius:14px; box-shadow:0 1px 3px rgba(0,0,0,0.07); overflow:hidden; }
    table { width:100%; border-collapse:collapse; }
    thead { background:#f9fafb; }
    th { padding:13px 18px; text-align:left; font-size:12px; font-weight:600; color:#6b7280; text-transform:uppercase; letter-spacing:0.5px; border-bottom:1px solid #e5e7eb; }
    td { padding:14px 18px; font-size:14px; border-bottom:1px solid #f3f4f6; }
    tr:last-child td { border-bottom:none; }
    tr:hover td { background:#f9fafb; }
    .badge { display:inline-block; padding:3px 10px; border-radius:100px; font-size:11.5px; font-weight:500; }
    .badge-male   { background:#eff4ff; color:#1a56db; }
    .badge-female { background:#fdf4ff; color:#9333ea; }
    .badge-other  { background:#f0fdf4; color:#16a34a; }
    .actions { display:flex; gap:8px; }
    .btn-edit   { padding:6px 12px; background:#eff4ff; color:#1a56db; border-radius:7px; text-decoration:none; font-size:12.5px; font-weight:500; transition:all 0.2s; }
    .btn-edit:hover { background:#1a56db; color:#fff; }
    .btn-delete { padding:6px 12px; background:#fef2f2; color:#b91c1c; border-radius:7px; border:none; font-size:12.5px; font-weight:500; cursor:pointer; transition:all 0.2s; }
    .btn-delete:hover { background:#b91c1c; color:#fff; }
    .empty { text-align:center; padding:60px; color:#9ca3af; font-size:14px; }
</style>
</head>
<body>

<nav class="topbar">
    <div class="brand">UserPortal</div>
</nav>

<main class="main">

    <div class="page-header">
        <h1>All Users</h1>
        <a href="{{ route('users.create') }}" class="btn-primary">+ Add User</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">✓ {{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">⚠ {{ session('error') }}</div>
    @endif

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>SN</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Email</th>
                    <th>Username</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td><strong>{{ $user->firstName }} {{ $user->lastName }}</strong></td>
                    <td><span class="badge badge-{{ $user->gender }}">{{ ucfirst($user->gender) }}</span></td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->userName }}</td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('users.edit', $user->id) }}" class="btn-edit">Edit</a>
                            <form action="{{ route('users.delete', $user->id) }}" method="post" onsubmit="return confirm('Delete this user?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="empty">No users found. <a href="{{ route('users.create') }}">Add one</a></td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</main>
</body>
</html>

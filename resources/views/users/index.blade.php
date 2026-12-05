
@extends('layouts.app')

@section('title', 'User Management')
@section('page-heading', 'User Management')

@section('content')

<style>
    .page-header{display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap;margin-bottom:25px}
    .page-header h1{color:#193d59;font-size:27px;font-weight:900}
    .page-header p{color:#829db1;font-size:13px;margin-top:4px}
    .primary-btn{display:inline-block;background:#269ed9;color:white;padding:11px 17px;border:0;border-radius:11px;text-decoration:none;font-family:inherit;font-size:13px;font-weight:900;cursor:pointer}
    .primary-btn:hover{background:#1688c2}
    .notice{padding:13px 16px;border-radius:11px;margin-bottom:17px;font-size:13px;font-weight:800}
    .success-notice{background:#ddf7eb;color:#278a69}
    .error-notice{background:#ffe5e5;color:#bd5555}
    .credential-card{background:#eaf8ff;border:1px solid #b9e5fa;border-radius:15px;padding:20px;margin-bottom:20px}
    .credential-card h3{color:#193d59;font-size:17px;font-weight:900;margin-bottom:6px}
    .credential-card p{color:#52758f;font-size:12px;margin-bottom:13px}
    .credential-row{display:flex;gap:10px;flex-wrap:wrap;margin:8px 0}
    .credential-item{background:white;border:1px solid #dceaf3;border-radius:9px;padding:10px 13px;min-width:180px}
    .credential-item small{display:block;color:#829db1;font-size:10px;font-weight:800;margin-bottom:4px}
    .credential-item strong{color:#193d59;font-size:14px;word-break:break-all}
    .copy-btn{background:#269ed9;color:white;border:0;border-radius:8px;padding:8px 12px;font-size:11px;font-weight:900;cursor:pointer}
    .filter-card,.table-card{background:white;border:1px solid #e4eff7;border-radius:17px;padding:21px;margin-bottom:20px;box-shadow:0 5px 18px rgba(52,116,153,.04)}
    .filter-form{display:flex;gap:12px;flex-wrap:wrap}
    .filter-form input,.filter-form select{padding:11px 13px;border:1px solid #dceaf3;border-radius:10px;outline:none;font-family:inherit;color:#3c5c72;background:#fbfdff}
    .filter-form input{flex:1;min-width:180px}
    .filter-form select{min-width:150px}
    .reset-btn{padding:11px 15px;border-radius:10px;background:#edf5fa;color:#52758f;text-decoration:none;font-size:12px;font-weight:900}
    .table-wrap{overflow-x:auto}
    table{width:100%;border-collapse:collapse;min-width:850px}
    th{background:#f1f8fd;color:#64849c;text-align:left;padding:13px;font-size:11px;font-weight:900}
    td{padding:14px 13px;border-bottom:1px solid #edf3f7;color:#52758f;font-size:12px;font-weight:700;vertical-align:middle}
    .user-name{color:#193d59;font-weight:900}
    .username{color:#218ec6;font-weight:900}
    .muted{display:block;color:#829db1;font-size:10px;margin-top:4px}
    .role-badge{display:inline-block;padding:6px 11px;border-radius:20px;background:#e1f3ff;color:#218ec6;font-size:10px;font-weight:900;text-transform:uppercase}
    .role-admin{background:#e8e8ff;color:#6666b8}
    .role-customer{background:#ddf7eb;color:#278a69}
    .actions{display:flex;align-items:center;gap:7px}
    .edit-btn,.delete-btn{border:0;padding:7px 10px;border-radius:8px;font-family:inherit;font-size:11px;font-weight:900;cursor:pointer;text-decoration:none}
    .edit-btn{background:#e1f3ff;color:#218ec6}
    .delete-btn{background:#ffe5e5;color:#bd5555}
    .empty-state{text-align:center;padding:35px;color:#829db1}
    .pagination{margin-top:18px}
</style>

<div class="page-header">
    <div>
        <h1>User Management 👥</h1>
        <p>Kelola akun Administrator, Operator, dan Customer.</p>
    </div>
    <a href="{{ route('users.create') }}" class="primary-btn">+ Tambah User</a>
</div>

@if(session('success'))
    <div class="notice success-notice">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="notice error-notice">{{ session('error') }}</div>
@endif

@if($errors->any())
    <div class="notice error-notice">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

@if(session('newCredentials'))
    @php($credentials = session('newCredentials'))

    <div class="credential-card">
        <h3>🎉 Akun Customer Berhasil Dibuat!</h3>
        <p>
            Simpan informasi login berikut dan berikan kepada Customer.
            Password awal hanya ditampilkan pada kesempatan ini.
        </p>

        <div class="credential-row">
            <div class="credential-item">
                <small>NAMA CUSTOMER</small>
                <strong>{{ $credentials['name'] }}</strong>
            </div>
            <div class="credential-item">
                <small>USERNAME</small>
                <strong id="customerUsername">{{ $credentials['username'] }}</strong>
            </div>
            <div class="credential-item">
                <small>PASSWORD AWAL</small>
                <strong id="customerPassword">{{ $credentials['password'] }}</strong>
            </div>
        </div>

        <button
            type="button"
            class="copy-btn"
            onclick="copyCustomerCredentials()"
        >
            Salin Username & Password
        </button>
    </div>
@endif

<div class="filter-card">
    <form action="{{ route('users.index') }}" method="GET" class="filter-form">
        <input
            type="text"
            name="search"
            placeholder="Cari nama, email, atau username..."
            value="{{ request('search') }}"
        >

        <select name="role">
            <option value="">Semua Role</option>
            @foreach($roles as $role)
                <option value="{{ $role->id }}" @selected(request('role') == $role->id)>
                    {{ ucfirst($role->name) }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="primary-btn">Cari</button>
        <a href="{{ route('users.index') }}" class="reset-btn">Reset</a>
    </form>
</div>

<div class="table-card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama User</th>
                    <th>Username</th>
                    <th>Email Login</th>
                    <th>Customer Terhubung</th>
                    <th>Role</th>
                    <th>Terdaftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $index => $user)
                    <tr>
                        <td>{{ $users->firstItem() + $index }}</td>

                        <td class="user-name">
                            {{ $user->name }}
                            @if(auth()->id() === $user->id)
                                <small>(Anda)</small>
                            @endif
                        </td>

                        <td class="username">
                            {{ $user->username ?: '-' }}
                        </td>

                        <td>{{ $user->email }}</td>

                        <td>
                            @if($user->customer)
                                {{ $user->customer->name }}
                            @elseif(($user->role?->name ?? '') === 'customer')
                                <span class="muted">Belum terhubung</span>
                            @else
                                -
                            @endif
                        </td>

                        <td>
                            <span class="role-badge role-{{ $user->role->name ?? 'operator' }}">
                                {{ $user->role->name ?? 'No role' }}
                            </span>
                        </td>

                        <td>{{ $user->created_at?->format('d M Y') ?? '-' }}</td>

                        <td>
                            <div class="actions">
                                <a href="{{ route('users.edit', $user) }}" class="edit-btn">
                                    Edit
                                </a>

                                @if(auth()->id() !== $user->id)
                                    <form
                                        action="{{ route('users.destroy', $user) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus akun ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="delete-btn">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">Belum ada akun user.</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $users->links() }}
    </div>
</div>

<script>
    function copyCustomerCredentials() {
        const username = document.getElementById('customerUsername').innerText;
        const password = document.getElementById('customerPassword').innerText;

        navigator.clipboard.writeText(
            'Username: ' + username + '\nPassword: ' + password
        ).then(() => {
            alert('Username dan password berhasil disalin.');
        }).catch(() => {
            alert('Gagal menyalin. Silakan salin secara manual.');
        });
    }
</script>

@endsection

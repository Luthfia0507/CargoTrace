
@extends('layouts.app')

@section('title', 'User Management')
@section('page-heading', 'User Management')

@section('content')

<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .page-header h1 {
        color: #193d59;
        font-size: 27px;
        font-weight: 900;
    }

    .page-header p {
        color: #829db1;
        font-size: 13px;
        margin-top: 4px;
    }

    .primary-btn {
        display: inline-block;
        background: #269ed9;
        color: white;
        padding: 11px 17px;
        border: 0;
        border-radius: 11px;
        text-decoration: none;
        font-family: inherit;
        font-size: 13px;
        font-weight: 900;
        cursor: pointer;
    }

    .primary-btn:hover {
        background: #1688c2;
    }

    .notice {
        padding: 13px 16px;
        border-radius: 11px;
        margin-bottom: 17px;
        font-size: 13px;
        font-weight: 800;
    }

    .success-notice {
        background: #ddf7eb;
        color: #278a69;
    }

    .error-notice {
        background: #ffe5e5;
        color: #bd5555;
    }

    .filter-card,
    .table-card {
        background: white;
        border: 1px solid #e4eff7;
        border-radius: 17px;
        padding: 21px;
        margin-bottom: 20px;
        box-shadow: 0 5px 18px rgba(52,116,153,.04);
    }

    .filter-form {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .filter-form input,
    .filter-form select {
        padding: 11px 13px;
        border: 1px solid #dceaf3;
        border-radius: 10px;
        outline: none;
        font-family: inherit;
        color: #3c5c72;
        background: #fbfdff;
    }

    .filter-form input {
        flex: 1;
        min-width: 180px;
    }

    .filter-form select {
        min-width: 150px;
    }

    .reset-btn {
        padding: 11px 15px;
        border-radius: 10px;
        background: #edf5fa;
        color: #52758f;
        text-decoration: none;
        font-size: 12px;
        font-weight: 900;
    }

    .table-wrap {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    th {
        background: #f1f8fd;
        color: #64849c;
        text-align: left;
        padding: 13px;
        font-size: 11px;
        font-weight: 900;
    }

    td {
        padding: 14px 13px;
        border-bottom: 1px solid #edf3f7;
        color: #52758f;
        font-size: 12px;
        font-weight: 700;
    }

    .user-name {
        color: #193d59;
        font-weight: 900;
    }

    .role-badge {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        background: #e1f3ff;
        color: #218ec6;
        font-size: 10px;
        font-weight: 900;
        text-transform: uppercase;
    }

    .role-admin {
        background: #e8e8ff;
        color: #6666b8;
    }

    .role-customer {
        background: #ddf7eb;
        color: #278a69;
    }

    .actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .edit-btn,
    .delete-btn {
        border: 0;
        padding: 7px 10px;
        border-radius: 8px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 900;
        cursor: pointer;
        text-decoration: none;
    }

    .edit-btn {
        background: #e1f3ff;
        color: #218ec6;
    }

    .delete-btn {
        background: #ffe5e5;
        color: #bd5555;
    }

    .empty-state {
        text-align: center;
        padding: 35px;
        color: #829db1;
    }

    .pagination {
        margin-top: 18px;
    }
</style>

<div class="page-header">
    <div>
        <h1>User Management 👥</h1>
        <p>Manage administrator, operator, and customer accounts.</p>
    </div>

    <a href="{{ route('users.create') }}" class="primary-btn">
        + Add User
    </a>
</div>

@if(session('success'))
    <div class="notice success-notice">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="notice error-notice">{{ session('error') }}</div>
@endif

<div class="filter-card">
    <form action="{{ route('users.index') }}" method="GET" class="filter-form">
        <input
            type="text"
            name="search"
            placeholder="Search name or email..."
            value="{{ request('search') }}"
        >

        <select name="role">
            <option value="">All Roles</option>
            @foreach($roles as $role)
                <option value="{{ $role->id }}" @selected(request('role') == $role->id)>
                    {{ ucfirst($role->name) }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="primary-btn">Search</button>
        <a href="{{ route('users.index') }}" class="reset-btn">Reset</a>
    </form>
</div>

<div class="table-card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Registered</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $index => $user)
                    <tr>
                        <td>{{ $users->firstItem() + $index }}</td>

                        <td class="user-name">
                            {{ $user->name }}
                            @if(auth()->id() === $user->id)
                                <small>(You)</small>
                            @endif
                        </td>

                        <td>{{ $user->email }}</td>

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
                                        onsubmit="return confirm('Are you sure you want to delete this user?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="delete-btn">
                                            Delete
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                No user accounts found.
                            </div>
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

@endsection

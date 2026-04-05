@extends('layouts.app')
@section('title', 'Manage Staff – TendeRushQ')
@section('content')

<div class="page-header">
    <h2 class="page-title mb-0"><i class="fa-solid fa-users"></i> Staff Accounts</h2>
    <a href="{{ route('staff.create') }}" class="btn-main"><i class="fa-solid fa-user-plus"></i> Add Staff</a>
</div>

<form class="search-bar" method="GET" action="{{ route('staff.index') }}">
    <input type="text" name="q" placeholder="Search by name or email..." value="{{ $search }}"/>
    <button class="btn-search" type="submit"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
    @if($search) <a href="{{ route('staff.index') }}" class="btn-cancel">Clear</a> @endif
</form>

<div class="panel">
    <div class="panel-head">
        <h3><i class="fa-solid fa-users"></i> Staff Users</h3>
        <span style="font-size:.8rem;color:var(--muted);">{{ $staff->total() }} record(s)</span>
    </div>
    <div class="panel-body p0">
        <div class="table-wrap">
        <table>
            <thead>
                <tr><th>#</th><th>Name</th><th>Email</th><th>Role</th><th>Registered</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @foreach($staff as $s)
                <tr>
                    <td>{{ $s->id }}</td>
                    <td>{{ $s->name }}</td>
                    <td>{{ $s->email }}</td>
                    <td><span class="badge bg-secondary">{{ $s->role }}</span></td>
                    <td style="font-size:.82rem;color:var(--muted);">{{ $s->created_at->format('Y-m-d') }}</td>
                    <td>
                        <div class="action-btns">
                            <a href="{{ route('staff.edit', $s) }}" class="btn-action btn-edit"><i class="fa-solid fa-pen"></i></a>
                            <form method="POST" action="{{ route('staff.destroy', $s) }}"
                                  onsubmit="return confirm('Delete {{ $s->name }}?')">
                                @csrf @method('DELETE')
                                <button class="btn-action btn-del"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        </div>
        <div class="pagination">{{ $staff->links() }}</div>
    </div>
</div>
@endsection
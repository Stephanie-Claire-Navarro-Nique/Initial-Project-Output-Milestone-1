@extends('layouts.app')
@section('title', 'Dashboard – TendeRushQ')
@section('content')

<div class="greeting">
    <h2><i class="fa-solid fa-gauge-high"></i> Dashboard</h2>
    <p>Welcome back, {{ auth()->user()->name }}. Here's today's queue overview.</p>
</div>

<div class="stats-grid">
    <div class="stat-card sc-1"><i class="fa-solid fa-users stat-icon"></i><div class="num">{{ $total }}</div><div class="lbl">Total Patients</div></div>
    <div class="stat-card sc-2"><i class="fa-solid fa-clock stat-icon"></i><div class="num">{{ $waiting }}</div><div class="lbl">Waiting</div></div>
    <div class="stat-card sc-3"><i class="fa-solid fa-circle-check stat-icon"></i><div class="num">{{ $served }}</div><div class="lbl">Served</div></div>
    <div class="stat-card sc-4"><i class="fa-solid fa-building-columns stat-icon"></i><div class="num">{{ $depts->count() }}</div><div class="lbl">Departments Active</div></div>
</div>

<div class="content-grid">
    <div class="panel">
        <div class="panel-head"><h3><i class="fa-solid fa-building-user"></i> Patients by Department</h3></div>
        <div class="panel-body">
            @forelse($depts as $d)
            <div class="dept-row">
                <div class="dept-meta">
                    <span class="dept-name">{{ $d->code }}</span>
                    <span class="dept-count">{{ $d->patients_count }} patient{{ $d->patients_count > 1 ? 's' : '' }}</span>
                </div>
                <div class="bar-track">
                    <div class="bar-fill" style="width:{{ $total ? round($d->patients_count / $total * 100) : 0 }}%"></div>
                </div>
            </div>
            @empty
            <p class="text-muted small">No data yet.</p>
            @endforelse
        </div>
    </div>

    <div class="sidebar">
        <div class="action-card">
            <p>Register a new patient to the queue</p>
            <a href="{{ route('patients.create') }}" class="action-btn"><i class="fa-solid fa-user-plus"></i> Register Patient</a>
        </div>
        <div class="panel">
            <div class="panel-head"><h3><i class="fa-solid fa-key"></i> Session Info</h3></div>
            <div class="panel-body">
                <div class="session-box">
                    <div class="srow"><span>User ID</span><span>#{{ auth()->id() }}</span></div>
                    <div class="srow"><span>Email</span><span>{{ auth()->user()->email }}</span></div>
                    <div class="srow"><span>Role</span><span>{{ auth()->user()->role }}</span></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
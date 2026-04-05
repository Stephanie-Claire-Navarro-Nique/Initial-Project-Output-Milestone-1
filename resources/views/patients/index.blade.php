@extends('layouts.app')
@section('title', 'Patient Queue – TendeRushQ')
@section('content')

<div class="page-header">
    <h2 class="page-title mb-0"><i class="fa-solid fa-table-list"></i> Patient Queue</h2>
    <a href="{{ route('patients.create') }}" class="btn-main"><i class="fa-solid fa-user-plus"></i> Register Patient</a>
</div>

@if(auth()->user()->isAdmin())
<div class="panel queue-counter-panel">
    <div class="panel-head">
        <h3><i class="fa-solid fa-arrow-up-1-9"></i> Queue Counters</h3>
        <form method="POST" action="{{ route('patients.resetQueue') }}"
              onsubmit="return confirm('Reset ALL counters?')">
            @csrf
            <input type="hidden" name="dept_id" value=""/>
            <button class="btn-action btn-del" style="font-size:.78rem;padding:5px 12px;border-radius:8px;">
                <i class="fa-solid fa-rotate-left"></i> Reset All
            </button>
        </form>
    </div>
    <div class="panel-body p24">
        <div class="counter-grid">
            @foreach($counters as $dept)
            <div class="counter-card">
                <div class="counter-dept">{{ $dept->code }}</div>
                <div class="counter-num">{{ str_pad($dept->queueCounter?->counter ?? 0, 3, '0', STR_PAD_LEFT) }}</div>
                <div class="counter-label">{{ $dept->label }}</div>
                <form method="POST" action="{{ route('patients.resetQueue') }}"
                      onsubmit="return confirm('Reset {{ $dept->code }}?')">
                    @csrf
                    <input type="hidden" name="dept_id" value="{{ $dept->id }}"/>
                    <button class="counter-reset-btn"><i class="fa-solid fa-rotate-left"></i> Reset</button>
                </form>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

<form class="search-bar" method="GET" action="{{ route('patients.index') }}">
    <input type="text" name="q" placeholder="Search by name, queue #, dept, mobile..." value="{{ $search }}"/>
    <button class="btn-search" type="submit"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
    @if($search) <a href="{{ route('patients.index') }}" class="btn-cancel">Clear</a> @endif
</form>

<div class="panel">
    <div class="panel-head">
        <h3><i class="fa-solid fa-table-list"></i> All Patients</h3>
        <span style="font-size:.8rem;color:var(--muted);">{{ $patients->total() }} record(s)</span>
    </div>
    <div class="panel-body p0">
        @if($patients->isEmpty())
            <p class="no-data"><i class="fa-solid fa-inbox" style="font-size:2rem;display:block;margin-bottom:10px;opacity:.4;"></i>No patients found.</p>
        @else
        <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Queue #</th><th>Name</th><th>Mobile</th>
                    <th>Dept</th><th>Time</th><th>Status</th><th>By</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($patients as $p)
                <tr>
                    <td class="qno">{{ $p->queue_no }}</td>
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->mobile }}</td>
                    <td><span class="badge b-dept">{{ $p->department->code }}</span></td>
                    <td style="color:var(--muted);font-size:.82rem;">{{ $p->created_at->format('Y-m-d H:i') }}</td>
                    <td>
                        <div class="dropdown">
                            @php
                                $statusClass = match($p->status->name) {
                                    'Waiting'     => 'b-wait',
                                    'Served'      => 'b-done',
                                    'In Progress' => 'b-prog',
                                    default       => 'b-cancel',
                                };
                            @endphp
                            <span class="badge {{ $statusClass }} dropdown-toggle" role="button"
                                  data-bs-toggle="dropdown">{{ $p->status->name }}</span>
                            <ul class="dropdown-menu">
                                @foreach(\App\Models\Status::all() as $s)
                                <li>
                                    <form method="POST" action="{{ route('patients.status', $p) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status_id" value="{{ $s->id }}"/>
                                        <button class="dropdown-item">{{ $s->name }}</button>
                                    </form>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </td>
                    <td style="font-size:.8rem;color:var(--muted);">{{ $p->registeredBy?->name ?? '—' }}</td>
                    <td>
                        <div class="action-btns">
                            <a href="{{ route('patients.edit', $p) }}" class="btn-action btn-edit" title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            @can('delete', $p)
                            <form method="POST" action="{{ route('patients.destroy', $p) }}"
                                  onsubmit="return confirm('Delete {{ $p->name }}?')">
                                @csrf @method('DELETE')
                                <button class="btn-action btn-del"><i class="fa-solid fa-trash"></i></button>
                            </form>
                            @endcan
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        </div>
        <div class="pagination">{{ $patients->links() }}</div>
        @endif
    </div>
</div>
@endsection
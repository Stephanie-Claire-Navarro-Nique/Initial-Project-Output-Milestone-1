@extends('layouts.app')
@section('title', 'Edit Patient – TendeRushQ')
@section('content')

<h2 class="page-title" style="text-align:center;"><i class="fa-solid fa-pen-to-square"></i> Edit Patient</h2>

@if($errors->any())
<div class="alert-err"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<div class="panel" style="max-width:450px;margin:0 auto;">
    <div class="panel-head"><h3><i class="fa-solid fa-pen-to-square"></i> Patient Details</h3></div>
    <div class="panel-body p24">
        <form method="POST" action="{{ route('patients.update', $patient) }}">
            @csrf @method('PUT')

            <div class="field">
                <label><i class="fa-solid fa-user fa-xs"></i> Full Name</label>
                <input type="text" name="name" value="{{ old('name', $patient->name) }}"/>
            </div>

            <div class="field">
                <label><i class="fa-solid fa-mobile-screen fa-xs"></i> Mobile Number</label>
                <input type="text" name="mobile" maxlength="11" value="{{ old('mobile', $patient->mobile) }}"/>
            </div>

            {{-- DEPARTMENT: readonly, cannot be changed --}}
            <div class="field">
                <label><i class="fa-solid fa-building fa-xs"></i> Department
                    <span style="font-size:.75rem;color:var(--muted);font-weight:400;">(cannot be changed)</span>
                </label>
                <input type="text" value="{{ $patient->department->code }} – {{ $patient->department->label }}"
                    readonly style="background:var(--input-bg, #f3f4f6);cursor:not-allowed;opacity:.7;"/>
                {{-- Hidden input to keep dept_id in the request --}}
                <input type="hidden" name="dept_id" value="{{ $patient->dept_id }}"/>
            </div>

            {{-- QUEUE NO: readonly display --}}
            <div class="field">
                <label><i class="fa-solid fa-hashtag fa-xs"></i> Queue Number
                    <span style="font-size:.75rem;color:var(--muted);font-weight:400;">(auto-generated)</span>
                </label>
                <input type="text" value="{{ $patient->queue_no }}"
                    readonly style="background:var(--input-bg, #f3f4f6);cursor:not-allowed;opacity:.7;"/>
            </div>

            <div class="field">
                <label><i class="fa-solid fa-circle-dot fa-xs"></i> Status</label>
                <select name="status_id">
                    @foreach($statuses as $s)
                    <option value="{{ $s->id }}" {{ old('status_id', $patient->status_id) == $s->id ? 'selected' : '' }}>
                        {{ $s->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label><i class="fa-solid fa-notes-medical fa-xs"></i> Notes</label>
                <textarea name="notes" rows="2">{{ old('notes', $patient->notes) }}</textarea>
            </div>

            <div class="btn-row">
                <button type="submit" class="btn-main"><i class="fa-solid fa-floppy-disk"></i> Save Changes</button>
                <a href="{{ route('patients.index') }}" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
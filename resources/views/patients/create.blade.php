@extends('layouts.app')
@section('title', 'Register Patient – TendeRushQ')
@section('content')

<h2 class="page-title" style="text-align:center;"><i class="fa-solid fa-user-plus"></i> Register Patient</h2>
<p class="page-sub" style="text-align:center;">Fill in the form to assign a queue number to a new patient.</p>

@if($errors->any())
<div class="alert-err"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<div class="panel" style="max-width:450px;margin:0 auto;">
    <div class="panel-head"><h3><i class="fa-solid fa-pen-to-square"></i> Patient Details</h3></div>
    <div class="panel-body p24">
        <form method="POST" action="{{ route('patients.store') }}">
            @csrf
            <div class="field">
                <label><i class="fa-solid fa-user fa-xs"></i> Full Name</label>
                <input type="text" name="name" placeholder="e.g. Juan Dela Cruz" value="{{ old('name') }}"/>
                <p class="hint">Letters only · minimum 3 characters</p>
            </div>
            <div class="field">
                <label><i class="fa-solid fa-mobile-screen fa-xs"></i> Mobile Number</label>
                <input type="text" name="mobile" placeholder="09XXXXXXXXX" maxlength="11" value="{{ old('mobile') }}"/>
                <p class="hint">Must start with 09 · 11 digits total</p>
            </div>
            <div class="field">
                <label><i class="fa-solid fa-building fa-xs"></i> Department</label>
                <select name="dept_id">
                    <option value="">— Select Department —</option>
                    @foreach($depts as $d)
                    <option value="{{ $d->id }}" {{ old('dept_id') == $d->id ? 'selected' : '' }}>
                        {{ $d->code }} – {{ $d->label }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label><i class="fa-solid fa-notes-medical fa-xs"></i> Notes <span style="color:var(--muted);font-weight:400;">(optional)</span></label>
                <textarea name="notes" rows="2" placeholder="Any additional notes...">{{ old('notes') }}</textarea>
            </div>
            <div class="btn-row">
                <button type="submit" class="btn-main"><i class="fa-solid fa-ticket"></i> Get Queue Number</button>
                <a href="{{ route('patients.index') }}" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
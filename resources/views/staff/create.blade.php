@extends('layouts.app')
@section('title', 'Add Staff – TendeRushQ')
@section('content')

<h2 class="page-title" style="text-align:center;"><i class="fa-solid fa-user-plus"></i> Add New Staff</h2>

@if($errors->any())
<div class="alert-err"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<div class="panel" style="max-width:450px;margin:0 auto;">
    <div class="panel-head"><h3><i class="fa-solid fa-users"></i> New Staff Account</h3></div>
    <div class="panel-body p24">
        <form method="POST" action="{{ route('staff.store') }}">
            @csrf
            <div class="field">
                <label><i class="fa-solid fa-user fa-xs"></i> Full Name</label>
                <input type="text" name="name" placeholder="e.g. Maria Santos" value="{{ old('name') }}"/>
                <p class="hint">Letters only · minimum 3 characters</p>
            </div>
            <div class="field">
                <label><i class="fa-solid fa-envelope fa-xs"></i> Email Address</label>
                <input type="email" name="email" placeholder="staff@hospital.com" value="{{ old('email') }}"/>
            </div>
            <div class="field">
                <label><i class="fa-solid fa-lock fa-xs"></i> Password</label>
                <input type="password" name="password" placeholder="Minimum 6 characters"/>
            </div>
            <div class="field">
                <label><i class="fa-solid fa-shield-halved fa-xs"></i> Confirm Password</label>
                <input type="password" name="password_confirmation" placeholder="Repeat password"/>
            </div>
            <div class="btn-row">
                <button type="submit" class="btn-main"><i class="fa-solid fa-user-plus"></i> Create Staff</button>
                <a href="{{ route('staff.index') }}" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
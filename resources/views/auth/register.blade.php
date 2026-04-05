@extends('layouts.auth')
@section('title', 'Sign Up – TendeRushQ')
@section('auth-title', 'Create Account')
@section('auth-sub', 'Register to manage the hospital queue')

@section('header-links')
    <a href="{{ route('login') }}" class="header-pill">
        <i class="fa-solid fa-arrow-left"></i> Back to Login
    </a>
@endsection

@section('content')

    @if($errors->any())
    <div class="alert-err">
        <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="field">
            <label><i class="fa-solid fa-user fa-xs"></i> Full Name</label>
            <input type="text" name="name" placeholder="e.g. Maria Santos"
                value="{{ old('name') }}" required/>
            <p class="hint">Letters only · at least 3 characters</p>
        </div>

        <div class="field">
            <label><i class="fa-solid fa-envelope fa-xs"></i> Email Address</label>
            <input type="email" name="email" placeholder="you@hospital.com"
                value="{{ old('email') }}" required/>
        </div>

        <div class="field">
            <label><i class="fa-solid fa-user-tag fa-xs"></i> Role</label>
            <select name="role">
                <option value="staff" {{ old('role') === 'staff' ? 'selected' : '' }}>Staff</option>
                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
            <p class="hint">Admins can manage all records and staff accounts.</p>
        </div>

        <div class="field">
            <label><i class="fa-solid fa-lock fa-xs"></i> Password</label>
            <input type="password" name="password"
                placeholder="Minimum 8 characters" required/>
        </div>

        <div class="field">
            <label><i class="fa-solid fa-shield-halved fa-xs"></i> Confirm Password</label>
            <input type="password" name="password_confirmation"
                placeholder="Repeat your password" required/>
        </div>

        <button type="submit" class="btn-main">
            <i class="fa-solid fa-user-plus"></i> Create Account
        </button>
    </form>

    <div class="divider">or</div>
    <p class="link-row">
        Already have an account? <a href="{{ route('login') }}">Login here</a>
    </p>

@endsection
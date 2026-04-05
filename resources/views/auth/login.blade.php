@extends('layouts.auth')
@section('title', 'Login – TendeRushQ')
@section('auth-title', 'Welcome Back')
@section('auth-sub', 'Login to the Hospital Queue Portal')

@section('header-links')
    <a href="{{ route('register') }}" class="header-pill">
        <i class="fa-solid fa-user-plus"></i> Sign Up
    </a>
@endsection

@section('content')

    {{-- Success message from registration --}}
    @if(session('status'))
        <div class="alert-ok">
            <i class="fa-solid fa-circle-check"></i> {{ session('status') }}
        </div>
    @endif

    {{-- Error messages --}}
    @if($errors->any())
    <div class="alert-err">
        <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="field">
            <label><i class="fa-solid fa-envelope fa-xs"></i> Email Address</label>
            <input type="email" name="email" placeholder="you@hospital.com"
                value="{{ old('email') }}" required autofocus/>
        </div>

        <div class="field">
            <label><i class="fa-solid fa-lock fa-xs"></i> Password</label>
            <input type="password" name="password"
                placeholder="Your password" required/>
        </div>

        <div class="check-row">
            <input type="checkbox" name="remember" id="rem"/>
            <label for="rem">Remember me</label>
        </div>

        <button type="submit" class="btn-main">
            Login <i class="fa-solid fa-arrow-right-to-bracket"></i>
        </button>
    </form>

    <div class="divider">or</div>
    <p class="link-row">
        Don't have an account? <a href="{{ route('register') }}">Sign Up here</a>
    </p>

@endsection
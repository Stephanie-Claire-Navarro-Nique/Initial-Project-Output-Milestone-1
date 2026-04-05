<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
    <title>@yield('title', 'TendeRushQ')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}"/>
    @vite(['resources/css/app.css'])
</head>
<body class="app-page">

<header class="site-header">
    <div class="brand">Tende<em>RushQ</em></div>
    <nav class="d-flex align-items-center gap-2 flex-wrap">
        <span class="nav-user">Hello, <strong>{{ auth()->user()->name }}</strong>
            @if(auth()->user()->isAdmin())
                <span class="badge bg-danger ms-1" style="font-size:.65rem;">Admin</span>
            @endif
        </span>

        <a href="{{ route('dashboard') }}"
           class="nav-btn {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-gauge-high"></i> Dashboard
        </a>

        <a href="{{ route('patients.index') }}"
           class="nav-btn {{ request()->routeIs('patients.*') ? 'active' : '' }}">
            <i class="fa-solid fa-user-plus"></i> Patients
        </a>

        @if(auth()->user()->isAdmin())
        <a href="{{ route('staff.index') }}"
           class="nav-btn {{ request()->routeIs('staff.*') ? 'active' : '' }}">
            <i class="fa-solid fa-users"></i> Staff
        </a>
        @endif

        <a href="{{ route('profile.edit') }}"
           class="nav-btn {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <i class="fa-solid fa-{{ auth()->user()->isAdmin() ? 'user-shield' : 'user' }}"></i> Profile
        </a>

        <form method="POST" action="{{ route('logout') }}" class="d-inline">
            @csrf
            <button type="submit" class="nav-btn danger" style="border:none;background:none;cursor:pointer;">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </button>
        </form>
    </nav>
</header>

<main class="main">
    @if(session('success'))
        <div class="alert-ok">{!! session('success') !!}</div>
    @endif
    @if(session('error'))
        <div class="alert-err">{{ session('error') }}</div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
@extends('layouts.app')
@section('title', 'Profile – TendeRushQ')
@section('content')

<h2 class="page-title"><i class="fa-solid fa-{{ $user->isAdmin() ? 'user-shield' : 'user' }}"></i>
    {{ $user->isAdmin() ? 'Admin Profile' : 'My Profile' }}
</h2>

@if(session('success'))
    <div class="alert-ok"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="alert-err"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<div class="profile-grid">
    <div class="panel profile-card">
        <div class="profile-banner"></div>
        <div class="profile-card-body">
            <div class="profile-avatar"><i class="fa-solid fa-{{ $user->isAdmin() ? 'user-shield' : 'user' }}"></i></div>
            <h3 class="profile-name">{{ $user->name }}</h3>
            <p class="profile-email">{{ $user->email }}</p>
            <span class="badge {{ $user->isAdmin() ? 'bg-danger' : 'bg-secondary' }}" style="font-size:.78rem;padding:5px 14px;">
                {{ ucfirst($user->role) }}
            </span>
            <div class="profile-meta">
                <div class="profile-meta-row">
                    <span><i class="fa-solid fa-calendar fa-xs"></i> Member Since</span>
                    <strong>{{ $user->created_at->format('F j, Y') }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="profile-right">
        <div class="panel" style="margin-bottom:20px;">
            <div class="panel-head"><h3><i class="fa-solid fa-pen-to-square"></i> Edit Profile</h3></div>
            <div class="panel-body p24">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf @method('PATCH')
                    <div class="field">
                        <label><i class="fa-solid fa-user fa-xs"></i> Full Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"/>
                    </div>
                    <div class="field">
                        <label><i class="fa-solid fa-envelope fa-xs"></i> Email Address</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}"/>
                    </div>
                    <div class="field">
                        <label><i class="fa-solid fa-lock fa-xs"></i> New Password
                            <span style="font-size:.75rem;color:var(--muted);font-weight:400;">(leave blank to keep current)</span>
                        </label>
                        <input type="password" name="password" placeholder="Enter new password"/>
                    </div>
                    <div class="field">
                        <label><i class="fa-solid fa-shield-halved fa-xs"></i> Confirm New Password</label>
                        <input type="password" name="password_confirmation" placeholder="Repeat new password"/>
                    </div>
                    <div class="btn-row">
                        <button type="submit" class="btn-main"><i class="fa-solid fa-floppy-disk"></i> Save Changes</button>
                    </div>
                </form>
            </div>
        </div>

        @if(auth()->user()->isAdmin())
        <div class="panel danger-zone">
            <div class="panel-head"><h3 style="color:#c0304a;"><i class="fa-solid fa-triangle-exclamation"></i> Danger Zone</h3></div>
            <div class="panel-body p24">
                <p style="font-size:.88rem;color:var(--muted);margin-bottom:16px;">
                    Permanently delete your account. This action <strong>cannot be undone</strong>.
                </p>
                <form method="POST" action="{{ route('profile.destroy') }}"
                      onsubmit="return confirm('Are you sure? This will permanently delete your account.')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-danger-full"><i class="fa-solid fa-trash"></i> Delete My Account</button>
                </form>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
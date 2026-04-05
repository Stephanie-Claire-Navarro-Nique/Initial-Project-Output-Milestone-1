@extends('layouts.app')
@section('title', 'Edit Staff – TendeRushQ')
@section('content')

<h2 class="page-title" style="text-align:center;"><i class="fa-solid fa-user-pen"></i> Edit Staff Account</h2>

@if($errors->any())
<div class="alert-err"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<div class="panel" style="max-width:500px;margin:0 auto;">
    <div class="panel-head"><h3><i class="fa-solid fa-user"></i> Staff #{{ $staff->id }}</h3></div>
    <div class="panel-body p24">
        <form method="POST" action="{{ route('staff.update', $staff) }}">
            @csrf @method('PUT')
            <div class="field">
                <label><i class="fa-solid fa-user fa-xs"></i> Full Name</label>
                <input type="text" name="name" value="{{ old('name', $staff->name) }}"/>
            </div>
            <div class="field">
                <label><i class="fa-solid fa-envelope fa-xs"></i> Email</label>
                <input type="email" name="email" value="{{ old('email', $staff->email) }}"/>
            </div>
            <div class="btn-row">
                <button type="submit" class="btn-main"><i class="fa-solid fa-floppy-disk"></i> Save Changes</button>
                <a href="{{ route('staff.index') }}" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
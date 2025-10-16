@extends('layouts.auth')

@section('title','Register')

@section('content')
<h2 class="text-center mb-4">Register</h2>

<!-- Error Validation -->
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('register') }}">
    @csrf
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control" required>
    </div>
    <button class="btn btn-pink w-100" type="submit">Register</button>
</form>

<div class="text-center mt-3 auth-footer">
    <span class="text-dark">Sudah punya akun?</span>
    <a href="{{ route('login') }}" class="text-pink fw-semibold">Login</a>
</div>
@endsection

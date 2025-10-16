@extends('layouts.auth')

@section('title','Login')
@section('auth-image', 'https://media.istockphoto.com/id/1216098308/id/foto/buket-bunga-campuran-yang-indah-di-tangan-wanita-pekerjaan-penjual-bunga-di-toko-bunga.jpg?s=612x612&w=0&k=20&c=7JSkH9ZWQ-u9FBj0bWKK-QaMpmtw4kPNQVKTNGvyNUY=')

@section('content')
<div class="text-center mb-4">
    <h2 class="fw-bold">Login</h2>
    <p class="text-muted">Masuk ke akun Rizqa Collection Anda 🌷</p>
</div>

<form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control form-control-lg" placeholder="Masukkan email" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control form-control-lg" placeholder="Masukkan password" required>
    </div>
    <button class="btn btn-pink btn-lg w-100 mb-3" type="submit">Login</button>
</form>

<div class="text-center mt-2">
    <p class="text-muted mb-0">Belum punya akun? 
        <a href="{{ route('register') }}" class="text-pink fw-semibold">Daftar Sekarang</a>
    </p>
</div>
@endsection

@extends('layouts.user')

@section('title', 'Dashboard User')

@section('content')
<div class="container mt-5">
    <h1>Dashboard User</h1>
    <p>Selamat datang, {{ auth()->user()->name }}!</p>

    <!-- Logout Button -->
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-danger mt-3">Logout</button>
    </form>
</div>
@endsection

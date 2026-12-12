@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="container page-head">
    <h1>Masuk</h1>
    <form class="form" method="POST" action="{{ route('login.attempt') }}" novalidate>
        @csrf
        <div class="field"><label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus></div>
        <div class="field"><label for="password">Password</label>
            <input id="password" type="password" name="password" required></div>
        <button class="btn" type="submit">Masuk</button>
        <p class="muted">Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai Student</a></p>
    </form>
</div>
@endsection

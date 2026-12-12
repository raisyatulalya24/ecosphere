@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<div class="container page-head">
    <h1>Daftar Akun Student</h1>
    <form class="form" method="POST" action="{{ route('register.store') }}" novalidate>
        @csrf
        <div class="field"><label for="name">Nama</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required maxlength="100" autofocus></div>
        <div class="field"><label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required maxlength="150"></div>
        <div class="field"><label for="password">Password (minimal 8 karakter)</label>
            <input id="password" type="password" name="password" required minlength="8"></div>
        <div class="field"><label for="password_confirmation">Konfirmasi password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required></div>
        <button class="btn" type="submit">Daftar</button>
        <p class="muted">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    </form>
</div>
@endsection

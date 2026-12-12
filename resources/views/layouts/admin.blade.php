<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — ECOSPHERE Admin</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="nav"><div class="container" style="max-width:none">
    <a class="brand" href="{{ route('admin.dashboard') }}">🌿 ECOSPHERE Admin</a>
    <nav class="nav-links">
        <a href="{{ route('home') }}">Lihat situs</a>
        <form method="POST" action="{{ route('logout') }}" class="inline">@csrf
            <button class="linklike" type="submit">Keluar ({{ auth()->user()->name }})</button></form>
    </nav>
</div></header>
<div class="admin">
    <aside class="side" aria-label="Menu admin">
        <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.dashboard')])>Dashboard</a>
        <a href="{{ route('admin.ecosystems.index') }}" @class(['active' => request()->routeIs('admin.ecosystems.*')])>Ekosistem</a>
        <a href="{{ route('admin.materials.index') }}" @class(['active' => request()->routeIs('admin.materials.*')])>Materi</a>
        <a href="{{ route('admin.quizzes.index') }}" @class(['active' => request()->routeIs('admin.quizzes.*', 'admin.questions.*')])>Kuis</a>
        <a href="{{ route('admin.simulations.index') }}" @class(['active' => request()->routeIs('admin.simulations.*')])>Parameter Simulasi</a>
    </aside>
    <div class="admin-main">
        @include('partials.flash')
        @yield('content')
    </div>
</div>
</body>
</html>

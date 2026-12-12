<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ECOSPHERE') — ECOSPHERE</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="nav @yield('navclass')">
    <div class="container">
        <a class="brand" href="{{ route('home') }}"><span class="brand-mark">🌿</span> ECOSPHERE</a>
        <nav class="nav-links" aria-label="Navigasi utama">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('explore') }}">Jelajahi</a>
            <a href="{{ route('explore', ['kategori' => 'ecosystems-biodiversity']) }}">Materi</a>
            @if(!auth()->check() || !auth()->user()->isAdmin())<a href="{{ route('simulators.index') }}">Simulasi</a>@endif
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                @else
                    <a href="{{ route('my.index') }}">Eksplorasi Saya</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="inline">@csrf
                    <button class="linklike" type="submit">Keluar</button>
                </form>
            @else
                <a class="pill-outline" href="{{ route('login') }}">Masuk</a>
                <a class="pill-solid" href="{{ route('register') }}">Daftar</a>
            @endauth
        </nav>
    </div>
</header>
<main>
    @if(trim($__env->yieldContent('navclass')) === '')
        <div class="container">@include('partials.flash')</div>
    @endif
    @yield('content')
</main>
<footer class="site-footer">
    <div class="container footer-cols">
        <div><a class="brand" href="{{ route('home') }}">🌿 ECOSPHERE</a><p>Discover. Explore. Understand. Protect.</p></div>
        <div><h4>Tautan</h4><a href="{{ route('home') }}">Beranda</a><a href="{{ route('explore') }}">Jelajahi</a><a href="{{ route('simulators.index') }}">Simulasi</a></div>
        <div><h4>Domain Belajar</h4>
            @foreach(\App\Models\Category::orderBy('sort_order')->get(['name', 'slug']) as $c)<a href="{{ route('explore', ['kategori' => $c->slug]) }}">{{ $c->name }}</a>@endforeach</div>
        <div><h4>Akun</h4>
            @auth<a href="{{ route('my.index') }}">Eksplorasi Saya</a>@else<a href="{{ route('login') }}">Masuk</a><a href="{{ route('register') }}">Daftar</a>@endauth</div>
    </div>
    <div class="container footer-bottom">© {{ date('Y') }} ECOSPHERE — Interactive Earth &amp; Climate Explorer</div>
</footer>
@stack('scripts')
</body>
</html>

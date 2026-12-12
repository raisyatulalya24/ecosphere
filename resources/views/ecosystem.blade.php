@extends('layouts.app')
@section('title', $ecosystem->name)
@section('navclass', 'nav-overlay')
@section('content')
@php($paras = array_values(array_filter(array_map('trim', preg_split('/\R/', $ecosystem->description)))))
<section class="hero-full hero-sm">
    <div class="hero-bg">@include('partials.art', ['slug' => $ecosystem->slug, 'path' => $ecosystem->image_path, 'alt' => $ecosystem->name])</div>
    <div class="container">
        <div class="eyebrow"><a href="{{ route('home') }}" style="color:#d4e3c8">Beranda</a> › <a href="{{ route('explore') }}" style="color:#d4e3c8">Jelajahi</a> › {{ $ecosystem->name }}</div>
        <h1 style="max-width:16ch">{{ $ecosystem->name }}</h1>
        <p>{{ \Illuminate\Support\Str::limit($paras[0] ?? '', 150) }}</p>
    </div>
</section>
<nav class="tabbar" aria-label="Bagian halaman"><div class="container">
    <a href="#ikhtisar" class="on">Ikhtisar</a><a href="#flora-fauna">Flora &amp; Fauna</a><a href="#kondisi">Kondisi</a><a href="#materi">Materi Terkait</a><a href="#simulasi">Simulasi ({{ $simulations->count() }})</a>
</div></nav>
<div class="container">
    @include('partials.flash')
    <section id="ikhtisar" class="block">
        <div class="two-col">
            <div>
                <h2>Ikhtisar</h2>
                @foreach($paras as $para)<p>{{ $para }}</p>@endforeach
                <ul class="info-list">
                    @if($ecosystem->location)<li><b>Lokasi</b><span>{{ $ecosystem->location }}</span></li>@endif
                    @if($ecosystem->climate)<li><b>Iklim</b><span>{{ $ecosystem->climate }}</span></li>@endif
                    @if($ecosystem->temperature_range)<li><b>Suhu</b><span>{{ $ecosystem->temperature_range }}</span></li>@endif
                </ul>
                <h3>Karakteristik Utama</h3>
                @include('partials.lines', ['text' => $ecosystem->characteristics])
            </div>
            <div class="rounded-img">@include('partials.art', ['slug' => $ecosystem->slug, 'path' => $ecosystem->image_path, 'alt' => $ecosystem->name])</div>
        </div>
    </section>

    <section id="flora-fauna" class="block">
        <h2>Flora &amp; Fauna</h2>
        <p class="sec-sub">Makhluk hidup yang membentuk jaring kehidupan di {{ $ecosystem->name }}.</p>
        <div class="facts-2">
            <div class="card"><h3>🌿 Flora</h3>@include('partials.lines', ['text' => $ecosystem->flora])</div>
            <div class="card"><h3>🐾 Fauna</h3>@include('partials.lines', ['text' => $ecosystem->fauna])</div>
        </div>
    </section>

    <section id="kondisi" class="block">
        <h2>Kondisi Lingkungan</h2>
        <div class="card" style="max-width:760px">@include('partials.lines', ['text' => $ecosystem->environment_conditions])</div>
    </section>

    <section id="materi" class="block">
        <h2>Materi Terkait</h2>
        <div class="grid">
        @forelse($materials as $m)
            <article class="card"><h3><a href="{{ route('materials.show', $m->slug) }}">{{ $m->title }}</a></h3>
                <p class="muted">{{ \Illuminate\Support\Str::limit(strip_tags(\Illuminate\Support\Str::markdown($m->content, ['html_input' => 'strip'])), 140) }}</p>
                <a class="more" href="{{ route('materials.show', $m->slug) }}">Baca materi →</a></article>
        @empty
            <p class="alert alert-info">Belum ada materi untuk ekosistem ini.</p>
        @endforelse
        </div>
    </section>

    <section id="simulasi" class="block">
        <h2>Simulasi {{ $ecosystem->name }}</h2>
        <p class="sec-sub">{{ $simulations->count() }} simulasi interaktif untuk ekosistem ini. @guest Kamu perlu <a href="{{ route('login') }}">masuk</a> atau <a href="{{ route('register') }}">daftar</a> (gratis) untuk menjalankannya.@endguest</p>
        <div class="sim-grid">
            @foreach($simulations as $i => $s)
                <a class="sim-card" href="{{ route('simulators.show', $s->slug) }}">
                    <span class="no">SIMULASI {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }} · {{ strtoupper($s->kindLabel()) }}</span>
                    <h3>{{ $s->name }}</h3>
                    <p>{{ \Illuminate\Support\Str::limit($s->description, 110) }}</p>
                </a>
            @endforeach
        </div>
    </section>
</div>
<script>
// tab penanda posisi
(function(){var links=[].slice.call(document.querySelectorAll('.tabbar a'));var secs=links.map(function(a){return document.querySelector(a.getAttribute('href'))});
window.addEventListener('scroll',function(){var y=window.scrollY+120,k=0;secs.forEach(function(s,i){if(s&&s.offsetTop<=y)k=i});links.forEach(function(a,i){a.classList.toggle('on',i===k)})},{passive:true});})();
</script>
@endsection

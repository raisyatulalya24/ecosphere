@extends('layouts.app')
@section('title', 'Beranda')
@section('navclass', 'nav-overlay')
@section('content')
<section class="hero-full">
    <div class="hero-bg">@include('partials.art', ['slug' => 'hero', 'alt' => 'Hutan hujan tropis'])</div>
    <div class="container">
        <div class="eyebrow">Interactive Earth &amp; Climate Explorer</div>
        <h1>Jelajahi Planet yang Hidup.</h1>
        <p>Pelajari ekosistem bumi, pahami iklim, dan temukan bagaimana kita dapat menjaga rumah bersama. Belajar dengan menjelajah, bereksperimen, lalu menguji pemahamanmu.</p>
        <div class="actions">
            <a class="btn btn-light" href="{{ route('explore') }}">Mulai Menjelajah →</a>
            <a class="btn btn-ghost" href="{{ route('explore', ['kategori' => 'ecosystems-biodiversity']) }}">Pelajari Materi</a>
        </div>
    </div>
</section>
<svg class="wave" viewBox="0 0 1440 60" preserveAspectRatio="none" aria-hidden="true"><path d="M0 60 L0 30 Q360 -10 720 25 T1440 15 V60Z" fill="#f6f2e8"/></svg>

<div class="container">
    @include('partials.flash')
    <h2 class="sec-title">Jelajahi Keajaiban Bumi</h2>
    <p class="sec-sub">ECOSPHERE adalah gerbang digital untuk menjelajahi, mempelajari, dan memahami dunia alam. Pilih sebuah ekosistem dan mulai dari sana.</p>
    <div class="tiles">
        @foreach($ecosystems as $e)
            <a class="tile" href="{{ route('ecosystems.show', $e->slug) }}">
                @include('partials.art', ['slug' => $e->slug, 'path' => $e->image_path, 'alt' => $e->name])
                <span>{{ $e->name }}<small>{{ $e->sims_count }} simulasi</small></span>
            </a>
        @endforeach
    </div>

    <h2 class="sec-title">Domain Pembelajaran</h2>
    <p class="sec-sub">Perdalam pengetahuanmu di lima bidang utama lingkungan hidup.</p>
    <div class="tiles">
        @foreach($categories as $c)
            <a class="tile" href="{{ route('explore', ['kategori' => $c->slug]) }}">
                @include('partials.art', ['slug' => $c->slug, 'alt' => $c->name])
                <span>{{ $c->name }}<small>{{ \Illuminate\Support\Str::limit($c->description, 60) }}</small></span>
            </a>
        @endforeach
    </div>

    <div class="banner">
        <div>
            <h2>Jelajahi Lewat Simulasi</h2>
            <p>{{ $simCount }} simulasi interaktif — 10 untuk setiap ekosistem. Ubah parameter, tekan Run, dan lihat sendiri bagaimana alam bereaksi.</p>
            <a class="btn btn-light" href="{{ route('simulators.index') }}">Coba Simulasi</a>
        </div>
        <div class="mini" aria-hidden="true">
            <strong>Food Chain Simulator</strong>
            <svg viewBox="0 0 300 110" width="100%"><polyline fill="none" stroke="#2f6b3a" stroke-width="3" points="0,80 40,70 80,55 120,45 160,40 200,38 240,36 300,35"/><polyline fill="none" stroke="#b08a2e" stroke-width="3" points="0,60 40,64 80,70 120,72 160,70 200,68 240,66 300,65"/><polyline fill="none" stroke="#9a3b2e" stroke-width="3" points="0,95 60,94 120,92 180,90 240,88 300,86"/></svg>
        </div>
    </div>

    <div class="cta">
        <div class="bgart">@include('partials.art', ['slug' => 'ecosystems-biodiversity', 'alt' => ''])</div>
        <h2>Masa Depan yang Lebih Hijau Dimulai dari Kamu</h2>
        <p>Terus menjelajah, terus belajar, dan bantu melindungi planet untuk generasi mendatang.</p>
        @guest<a class="btn btn-light" href="{{ route('register') }}">Mulai Belajar Gratis</a>@else<a class="btn btn-light" href="{{ route('explore') }}">Lanjut Menjelajah</a>@endguest
    </div>
</div>
@endsection

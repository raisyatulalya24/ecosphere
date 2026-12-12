@extends('layouts.app')
@section('title', 'Jelajahi')
@section('navclass', 'nav-overlay')
@section('content')
<section class="hero-full hero-sm">
    <div class="hero-bg">@include('partials.art', ['slug' => $current->slug ?? 'hero', 'alt' => ''])</div>
    <div class="container">
        <div class="eyebrow">Beranda › Jelajahi{{ $current ? ' › '.$current->name : '' }}</div>
        <h1 style="max-width:20ch">{{ $current ? $current->name : 'Jelajahi Ekosistem Bumi' }}</h1>
        <p>{{ $current ? $current->description : 'Temukan beragam ekosistem yang membuat planet kita unik dan luar biasa.' }}</p>
        <form class="search-pill" method="GET" action="{{ route('explore') }}" role="search">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari ekosistem atau materi…" maxlength="100" aria-label="Cari">
            <button type="submit">Cari</button>
        </form>
    </div>
</section>
<div class="container">
    @include('partials.flash')
    <div class="chips">
        <a class="chip @if(!$current && $q === '') active @endif" href="{{ route('explore') }}">Semua</a>
        @foreach($categories as $c)
            <a class="chip @if($current && $current->id === $c->id) active @endif" href="{{ route('explore', ['kategori' => $c->slug]) }}">{{ $c->name }}</a>
        @endforeach
    </div>

    @if($q !== '')
        <h2>Hasil pencarian “{{ $q }}”</h2>
        @if($ecosystems->isEmpty() && $materials->isEmpty())
            <p class="alert alert-info">Tidak ada hasil untuk kata kunci tersebut. Coba kata kunci lain.</p>
        @endif
        @if($ecosystems->isNotEmpty())<h3>Ekosistem</h3><div class="photo-grid">@foreach($ecosystems as $e) @include('partials.eco-card') @endforeach</div>@endif
        @if($materials->isNotEmpty())<h3 style="margin-top:1.4rem">Materi</h3><div class="grid">@foreach($materials as $m) @include('partials.material-card') @endforeach</div>@endif
    @else
        @if($ecosystems->isNotEmpty())
            <h2>Ekosistem</h2>
            <div class="photo-grid">@foreach($ecosystems as $e) @include('partials.eco-card') @endforeach</div>
        @endif
        @if($general->isNotEmpty())
            <h2 style="margin-top:1.8rem">Materi Umum</h2>
            <div class="grid">@foreach($general as $m) @include('partials.material-card') @endforeach</div>
        @endif
        @if($materials->isNotEmpty())
            <h2 style="margin-top:1.8rem">Materi</h2>
            <div class="grid">@foreach($materials as $m) @include('partials.material-card') @endforeach</div>
        @endif
        @if($current && $ecosystems->isEmpty() && $materials->isEmpty() && $general->isEmpty())
            <p class="alert alert-info">Belum ada konten aktif pada kategori ini.</p>
        @endif
        @unless($current)
            <h2 class="sec-title">Domain Pembelajaran</h2>
            <div class="tiles">@foreach($categories as $c)
                <a class="tile" href="{{ route('explore', ['kategori' => $c->slug]) }}">@include('partials.art', ['slug' => $c->slug, 'alt' => $c->name])<span>{{ $c->name }}</span></a>
            @endforeach</div>
        @endunless
    @endif
</div>
@endsection

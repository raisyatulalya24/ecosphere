@extends('layouts.app')
@section('title', 'Simulation Lab')
@section('navclass', 'nav-overlay')
@section('content')
<section class="hero-full hero-sm">
    <div class="hero-bg">@include('partials.art', ['slug' => 'hero', 'alt' => ''])</div>
    <div class="container">
        <div class="eyebrow">Beranda › Simulasi</div>
        <h1 style="max-width:14ch">Simulation Lab</h1>
        <p>Bereksperimen, jelajahi, dan lihat dampak pilihanmu. {{ $total }} simulasi interaktif menunggu.</p>
    </div>
</section>
<div class="container">
    @include('partials.flash')
    <div class="chips">@foreach($groups as $name => $list)<a class="chip" href="#{{ \Illuminate\Support\Str::slug($name) }}">{{ $name }} ({{ $list->count() }})</a>@endforeach</div>
    @foreach($groups as $name => $list)
        <section id="{{ \Illuminate\Support\Str::slug($name) }}" class="block" style="padding-top:.8rem">
            <h2>{{ $name }}</h2>
            <div class="sim-grid">
                @foreach($list as $i => $s)
                    <a class="sim-card" href="{{ route('simulators.show', $s->slug) }}">
                        <span class="no">{{ strtoupper($s->kindLabel()) }}</span>
                        <h3>{{ $s->name }}</h3>
                        <p>{{ \Illuminate\Support\Str::limit($s->description, 110) }}</p>
                    </a>
                @endforeach
            </div>
        </section>
    @endforeach
</div>
@endsection

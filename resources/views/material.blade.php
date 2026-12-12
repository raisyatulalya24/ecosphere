@extends('layouts.app')
@section('title', $material->title)
@section('navclass', 'nav-overlay')
@section('content')
<section class="hero-full hero-sm">
    <div class="hero-bg">@include('partials.art', ['slug' => $material->ecosystem->slug ?? $material->category->slug, 'path' => $material->image_path ?? ($material->ecosystem->image_path ?? null), 'alt' => $material->title])</div>
    <div class="container">
        <div class="eyebrow">
            <a href="{{ route('explore', ['kategori' => $material->category->slug]) }}" style="color:#d4e3c8">{{ $material->category->name }}</a>
            @if($material->ecosystem) › <a href="{{ route('ecosystems.show', $material->ecosystem->slug) }}" style="color:#d4e3c8">{{ $material->ecosystem->name }}</a> @endif
        </div>
        <h1 style="max-width:20ch">{{ $material->title }}</h1>
        <div class="progress" title="Materi {{ $pos }} dari {{ $total }}"><span style="width:{{ round($pos / $total * 100) }}%"></span></div>
        <small style="color:#d4e3c8">Materi {{ $pos }} dari {{ $total }}</small>
    </div>
</section>
<div class="container">
    @include('partials.flash')
    <div class="article-grid" style="margin-top:1.6rem">
        <article class="prose">
            {{-- Markdown: HTML mentah dibuang & tautan tidak aman diblokir (NFR-006) --}}
            {!! \Illuminate\Support\Str::markdown($material->content, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}

            @unless(auth()->check() && auth()->user()->isAdmin())
                @if($showSim || $showQuiz)
                    <div class="panel" style="margin-top:1.5rem">
                        <h3>Ayo lanjutkan belajar</h3>
                        <div class="actions-row">
                            @if($showSim)<a class="btn" href="{{ route('simulators.show', $material->simulation->slug) }}">🧪 Simulasi: {{ $material->simulation->name }}</a>@endif
                            @if($showQuiz)<a class="btn btn-earth" href="{{ route('quiz.show', $material->slug) }}">📝 Kerjakan Kuis</a>@endif
                        </div>
                        @guest<p class="muted">Kamu akan diminta masuk atau mendaftar terlebih dahulu (gratis, email apa saja).</p>@endguest
                    </div>
                @endif
            @endunless

            <div class="pager">
                <div>@if($prev)<a class="btn btn-outline" href="{{ route('materials.show', $prev->slug) }}">← {{ \Illuminate\Support\Str::limit($prev->title, 28) }}</a>@endif</div>
                <div>@if($next)<a class="btn" href="{{ route('materials.show', $next->slug) }}">{{ \Illuminate\Support\Str::limit($next->title, 28) }} →</a>@endif</div>
            </div>
        </article>
        <aside>
            @if($siblings->count() > 1)
            <div class="side-box"><h3>Materi Terkait</h3>
                @foreach($siblings as $sb)<a href="{{ route('materials.show', $sb->slug) }}" @if($sb->id === $material->id) style="font-weight:700" @endif>{{ $sb->title }}</a>@endforeach
            </div>
            @endif
            @if($material->ecosystem)
            <div class="side-box"><h3>Ekosistem</h3><a href="{{ route('ecosystems.show', $material->ecosystem->slug) }}">{{ $material->ecosystem->name }} — 10 simulasi →</a></div>
            @endif
        </aside>
    </div>
</div>
@endsection

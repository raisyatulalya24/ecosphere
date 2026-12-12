@extends('layouts.app')
@section('title', $simulation->name)
@section('navclass', 'nav-overlay')
@section('content')
@php($hasChart = $simulation->slug === 'food-chain' || ($simulation->kind && $simulation->kind !== 'balance'))
<section class="hero-full hero-sm">
    <div class="hero-bg">@include('partials.art', ['slug' => $simulation->ecosystem->slug ?? 'hero', 'alt' => ''])</div>
    <div class="container">
        <div class="eyebrow"><a href="{{ route('simulators.index') }}" style="color:#d4e3c8">Simulation Lab</a>@if($simulation->ecosystem) › <a href="{{ route('ecosystems.show', $simulation->ecosystem->slug) }}" style="color:#d4e3c8">{{ $simulation->ecosystem->name }}</a>@endif</div>
        <h1 style="max-width:22ch">{{ $simulation->name }}</h1>
        <p>{{ $simulation->description }}</p>
    </div>
</section>
<div class="container">
    @include('partials.flash')
    <div class="disclaimer" role="note" style="margin-top:1.2rem">Simulasi ini adalah model edukasi sederhana dan bukan prediksi ilmiah.</div>

    <div id="sim-root" class="sim-layout" data-slug="{{ $simulation->slug }}"
         data-kind="{{ $simulation->kind }}" data-config="{{ json_encode($simulation->config ?? new stdClass) }}"
         data-params="{{ json_encode($params) }}"
         data-save-url="{{ route('experiments.store', $simulation->slug) }}"
         data-my-url="{{ route('my.index') }}">
        <section class="panel" aria-label="Parameter">
            <h2>Parameter</h2>
            <div id="sim-controls"></div>
            <div class="actions-row">
                <button type="button" class="btn" id="btn-run">▶ Run</button>
                <button type="button" class="btn btn-outline" id="btn-reset">Reset</button>
            </div>
        </section>
        <section class="panel" aria-label="Hasil" aria-live="polite">
            <h2>Hasil</h2>
            @if($hasChart)<div class="chart-box" id="chart-box" hidden><canvas id="sim-chart" role="img" aria-label="Grafik hasil simulasi"></canvas></div>@endif
            <div id="sim-result"></div>
        </section>
    </div>

    <div class="two-col" style="align-items:start">
        <section class="panel" id="save-panel">
            <h2>Simpan Eksperimen</h2>
            <p class="muted">Jalankan simulasi (Run) terlebih dahulu, lalu beri judul.</p>
            <div class="field"><label for="exp-title">Judul (maks. 100 karakter)</label><input id="exp-title" type="text" maxlength="100"></div>
            <div class="field"><label for="exp-notes">Catatan (opsional, maks. 500 karakter)</label><textarea id="exp-notes" maxlength="500"></textarea></div>
            <button type="button" class="btn" id="btn-save" disabled>Simpan Eksperimen</button>
            <div id="save-msg" hidden role="alert"></div>
        </section>
        <section class="panel">
            <h2>Tentang Simulasi Ini</h2>
            <p>{{ $simulation->description }}</p>
            <p class="muted"><strong>Jenis model:</strong> {{ $simulation->kindLabel() }}. <strong>Cara membaca:</strong> ubah satu parameter pada satu waktu, tekan Run, lalu bandingkan hasilnya dengan nilai awal. Gunakan Reset untuk kembali ke nilai bawaan.</p>
            @if($simulation->ecosystem)<p><a href="{{ route('ecosystems.show', $simulation->ecosystem->slug) }}#simulasi">← Simulasi lain di {{ $simulation->ecosystem->name }}</a></p>@endif
        </section>
    </div>
</div>
@endsection
@push('scripts')
    @if($hasChart)<script src="{{ asset('vendor/chartjs/chart.umd.js') }}"></script>@endif
    @if($simulation->kind)
        <script src="{{ asset('js/sim/engine.js') }}"></script>
    @else
        <script src="{{ asset('js/sim/'.$simulation->slug.'.js') }}"></script>
    @endif
    <script src="{{ asset('js/sim-common.js') }}"></script>
@endpush

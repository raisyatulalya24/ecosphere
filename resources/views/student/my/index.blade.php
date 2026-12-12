@extends('layouts.app')
@section('title', 'Eksplorasi Saya')
@section('content')
<div class="container">
    <div class="page-head"><h1>Eksplorasi Saya</h1><p class="muted">Halo, {{ auth()->user()->name }}! Berikut aktivitas belajarmu.</p></div>
    <div class="stats-row">
        <div class="stat-card"><b>{{ $experiments->count() }}</b><span>Eksperimen tersimpan</span></div>
        <div class="stat-card"><b>{{ $attempts->count() }}</b><span>Percobaan kuis</span></div>
        <div class="stat-card"><b>{{ $avg ?? '–' }}{{ $avg !== null ? '%' : '' }}</b><span>Rata-rata skor kuis</span></div>
    </div>
    <div class="tabs" role="tablist">
        <a href="{{ route('my.index') }}" @class(['active' => $tab === 'eksperimen'])>Eksperimen ({{ $experiments->count() }})</a>
        <a href="{{ route('my.index', ['tab' => 'kuis']) }}" @class(['active' => $tab === 'kuis'])>Riwayat Kuis ({{ $attempts->count() }})</a>
    </div>

    @if($tab === 'eksperimen')
        @forelse($experiments as $x)
            <article class="card" style="margin-bottom:.7rem">
                <h3><a href="{{ route('experiments.show', $x->id) }}">{{ $x->title }}</a></h3>
                <p class="muted">{{ $x->simulation->name }} · {{ $x->created_at->format('d M Y H:i') }}</p>
                <p>{{ $x->summary_text }}</p>
            </article>
        @empty
            <div class="alert alert-info">Belum ada eksperimen tersimpan. <a href="{{ route('simulators.index') }}">Jalankan simulasi pertamamu</a>.</div>
        @endforelse
    @else
        @if($attempts->isEmpty())
            <div class="alert alert-info">Belum ada riwayat kuis. Buka sebuah materi lalu kerjakan kuisnya.</div>
        @else
            <div class="table-wrap"><table class="table">
                <thead><tr><th>Kuis</th><th>Skor</th><th>Tanggal</th><th></th></tr></thead>
                <tbody>@foreach($attempts as $a)
                    <tr><td>{{ $a->quiz->title }}</td><td>{{ $a->score }} ({{ $a->correct_count }}/{{ $a->total_questions }})</td>
                        <td>{{ $a->created_at->format('d M Y H:i') }}</td>
                        <td><a href="{{ route('quiz.result', $a->id) }}">Lihat hasil</a></td></tr>
                @endforeach</tbody>
            </table></div>
        @endif
    @endif
</div>
@endsection

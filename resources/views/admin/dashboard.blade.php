@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<h1>Dashboard</h1>
<p class="muted">Ringkasan angka agregat sistem.</p>
<div class="grid">
    @foreach($stats as $label => $n)
        <div class="card"><div class="stat">{{ $n }}</div><div class="muted">{{ $label }}</div></div>
    @endforeach
</div>
<h2 style="margin-top:1.6rem">Kelola Konten</h2>
<div class="actions-row">
    <a class="btn" href="{{ route('admin.ecosystems.index') }}">Ekosistem</a>
    <a class="btn" href="{{ route('admin.materials.index') }}">Materi</a>
    <a class="btn" href="{{ route('admin.quizzes.index') }}">Kuis</a>
    <a class="btn btn-outline" href="{{ route('admin.simulations.index') }}">Parameter Simulasi</a>
</div>
@endsection

@extends('layouts.admin')
@section('title', 'Parameter Simulasi')
@section('content')
<h1>Parameter Simulasi</h1>
<p class="muted">Admin hanya dapat mengubah deskripsi, label, satuan, dan nilai default. Rumus dan batas (min, max, step) terkunci.</p>
@foreach($items->groupBy(fn($x) => $x->ecosystem->name ?? 'Umum') as $grp => $list)<h2>{{ $grp }}</h2>@foreach($list as $s)
    <div class="card" style="margin-bottom:.8rem">
        <h3>{{ $s->name }}</h3><p class="muted">{{ $s->description }}</p>
        <p>Parameter: {{ $s->parameters->pluck('label')->implode(', ') }}</p>
        <div><a class="btn btn-sm" href="{{ route('admin.simulations.edit', $s) }}">Ubah</a></div>
    </div>
@endforeach
@endforeach
@endsection

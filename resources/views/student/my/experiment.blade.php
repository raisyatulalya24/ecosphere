@extends('layouts.app')
@section('title', $experiment->title)
@section('content')
@php
    $labels = $experiment->simulation->parameters->keyBy('param_key');
    $r = $experiment->result_summary;
    $presets = ['Hutan Hujan', 'Gurun', 'Tundra'];
@endphp
<div class="container">
    <div class="page-head">
        <p class="crumbs"><a href="{{ route('my.index') }}">← Eksplorasi Saya</a></p>
        <h1>{{ $experiment->title }}</h1>
        <p class="muted">{{ $experiment->simulation->name }} · {{ $experiment->created_at->format('d M Y H:i') }}</p>
    </div>
    <div class="grid" style="max-width:900px">
        <div class="panel"><h3>Parameter</h3>
            <table class="table"><tbody>
            @foreach($experiment->parameters as $k => $v)
                <tr><td>{{ $labels[$k]->label ?? $k }}</td>
                    <td>@if($k === 'preset'){{ $presets[$v] ?? $v }}@else{{ $v }}{{ ($labels[$k]->unit ?? null) ? ' '.$labels[$k]->unit : '' }}@endif</td></tr>
            @endforeach</tbody></table></div>
        <div class="panel"><h3>Ringkasan Hasil</h3>
            @if(($r['model'] ?? '') === 'food-chain')
                <table class="table"><tbody>
                    <tr><td>Produsen akhir</td><td>{{ $r['final']['producer'] ?? '-' }}</td></tr>
                    <tr><td>Herbivora akhir</td><td>{{ $r['final']['herbivore'] ?? '-' }}</td></tr>
                    <tr><td>Predator akhir</td><td>{{ $r['final']['predator'] ?? '-' }}</td></tr>
                </tbody></table><p><strong>{{ $r['label'] ?? '' }}</strong></p>
            @elseif(isset($r['stats']))
                <p><strong>{{ $r['label'] ?? '' }}</strong></p>
                <table class="table"><tbody>@foreach($r['stats'] as $st)<tr><td>{{ $st[0] }}</td><td>{{ $st[1] }}</td></tr>@endforeach</tbody></table>
            @else
                <table class="table"><tbody>
                    <tr><td>Skor suhu</td><td>{{ $r['temperature_score'] ?? '-' }}</td></tr>
                    <tr><td>Skor air</td><td>{{ $r['water_score'] ?? '-' }}</td></tr>
                    <tr><td>Skor total</td><td>{{ $r['score'] ?? '-' }}</td></tr>
                    <tr><td>Kategori</td><td>{{ ucfirst($r['category'] ?? '-') }}</td></tr>
                </tbody></table>
            @endif
        </div>
    </div>
    @if($experiment->notes)<div class="panel" style="max-width:900px;margin-top:1rem"><h3>Catatan</h3><p>{!! nl2br(e($experiment->notes)) !!}</p></div>@endif
    <form method="POST" action="{{ route('experiments.destroy', $experiment->id) }}" style="margin-top:1rem"
          onsubmit="return confirm('Hapus eksperimen ini? Tindakan tidak dapat dibatalkan.')">
        @csrf @method('DELETE')
        <button class="btn btn-danger" type="submit">Hapus Eksperimen</button>
    </form>
</div>
@endsection

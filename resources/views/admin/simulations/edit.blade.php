@extends('layouts.admin')
@section('title', 'Ubah '.$simulation->name)
@section('content')
<p class="crumbs"><a href="{{ route('admin.simulations.index') }}">← Parameter Simulasi</a></p>
<h1>{{ $simulation->name }}</h1>
<form class="form wide" method="POST" action="{{ route('admin.simulations.update', $simulation) }}">
    @csrf @method('PUT')
    <div class="field"><label for="description">Deskripsi</label><textarea id="description" name="description" required>{{ old('description', $simulation->description) }}</textarea></div>
    <div class="table-wrap"><table class="table">
        <thead><tr><th>Key (terkunci)</th><th>Label</th><th>Satuan</th><th>Min–Max (step)</th><th>Default</th></tr></thead>
        <tbody>@foreach($simulation->parameters as $p)
            <tr><td><code>{{ $p->param_key }}</code></td>
                <td><input type="text" name="params[{{ $p->id }}][label]" maxlength="100" value="{{ old("params.$p->id.label", $p->label) }}" required></td>
                <td><input type="text" name="params[{{ $p->id }}][unit]" maxlength="20" value="{{ old("params.$p->id.unit", $p->unit) }}"></td>
                <td>{{ $p->min_value + 0 }} – {{ $p->max_value + 0 }} ({{ $p->step_value + 0 }})</td>
                <td><input type="number" step="any" name="params[{{ $p->id }}][default]" value="{{ old("params.$p->id.default", $p->default_value + 0) }}" required></td></tr>
        @endforeach</tbody>
    </table></div>
    <button class="btn" type="submit" style="margin-top:1rem">Simpan</button>
</form>
@endsection

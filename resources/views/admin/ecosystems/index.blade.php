@extends('layouts.admin')
@section('title', 'Ekosistem')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center"><h1>Ekosistem</h1>
    <a class="btn" href="{{ route('admin.ecosystems.create') }}">+ Tambah</a></div>
<div class="table-wrap"><table class="table">
    <thead><tr><th>Nama</th><th>Slug</th><th>Materi</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse($items as $item)
        <tr><td>{{ $item->name }}</td><td>{{ $item->slug }}</td><td>{{ $item->materials_count }}</td>
            <td>@include('partials.toggle', ['type' => 'ecosystems'])</td>
            <td class="actions-row">
                <a class="btn btn-sm btn-outline" href="{{ route('admin.ecosystems.edit', $item) }}">Ubah</a>
                <form class="inline" method="POST" action="{{ route('admin.ecosystems.destroy', $item) }}" onsubmit="return confirm('Hapus ekosistem ini?')">
                    @csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
            </td></tr>
    @empty<tr><td colspan="5">Belum ada ekosistem.</td></tr>@endforelse
    </tbody></table></div>
@endsection

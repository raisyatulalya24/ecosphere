@extends('layouts.admin')
@section('title', 'Materi')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center"><h1>Materi</h1>
    <a class="btn" href="{{ route('admin.materials.create') }}">+ Tambah</a></div>
<div class="table-wrap"><table class="table">
    <thead><tr><th>Judul</th><th>Kategori</th><th>Ekosistem</th><th>Urutan</th><th>Kuis</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse($items as $item)
        <tr><td>{{ $item->title }}</td><td>{{ $item->category->name }}</td><td>{{ $item->ecosystem->name ?? '—' }}</td>
            <td>{{ $item->sort_order }}</td><td>{{ $item->quiz_count ? 'Ada' : '—' }}</td>
            <td>@include('partials.toggle', ['type' => 'materials'])</td>
            <td class="actions-row">
                <a class="btn btn-sm btn-outline" href="{{ route('admin.materials.edit', $item) }}">Ubah</a>
                <form class="inline" method="POST" action="{{ route('admin.materials.destroy', $item) }}" onsubmit="return confirm('Hapus materi ini?')">
                    @csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
            </td></tr>
    @empty<tr><td colspan="7">Belum ada materi.</td></tr>@endforelse
    </tbody></table></div>
@endsection

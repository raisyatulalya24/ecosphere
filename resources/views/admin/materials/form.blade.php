@extends('layouts.admin')
@section('title', $item->exists ? 'Ubah Materi' : 'Tambah Materi')
@section('content')
<h1>{{ $item->exists ? 'Ubah' : 'Tambah' }} Materi</h1>
<form class="form wide" method="POST" enctype="multipart/form-data"
      action="{{ $item->exists ? route('admin.materials.update', $item) : route('admin.materials.store') }}">
    @csrf @if($item->exists) @method('PUT') @endif
    <div class="field"><label for="title">Judul</label><input id="title" type="text" name="title" maxlength="150" value="{{ old('title', $item->title) }}" required></div>
    <div class="field"><label for="category_id">Kategori</label>
        <select id="category_id" name="category_id" required>
            @foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $item->category_id) == $c->id)>{{ $c->name }}</option>@endforeach
        </select></div>
    <div class="field"><label for="ecosystem_id">Ekosistem (opsional — hanya untuk kategori Ecosystems &amp; Biodiversity)</label>
        <select id="ecosystem_id" name="ecosystem_id"><option value="">— Tanpa ekosistem (Materi Umum) —</option>
            @foreach($ecosystems as $e)<option value="{{ $e->id }}" @selected(old('ecosystem_id', $item->ecosystem_id) == $e->id)>{{ $e->name }}</option>@endforeach
        </select></div>
    <div class="field"><label for="simulation_id">Simulasi (opsional)</label>
        <select id="simulation_id" name="simulation_id"><option value="">— Tanpa simulasi —</option>
            @foreach($simulations as $s)<option value="{{ $s->id }}" @selected(old('simulation_id', $item->simulation_id) == $s->id)>{{ $s->name }}@if($s->ecosystem) — {{ $s->ecosystem->name }}@endif</option>@endforeach
        </select></div>
    <div class="field"><label for="content">Isi materi (Markdown)</label>
        <textarea id="content" name="content" style="min-height:280px;font-family:monospace" required>{{ old('content', $item->content) }}</textarea>
        <small class="muted">Contoh: <code>## Judul</code>, <code>**tebal**</code>, <code>- daftar</code>. HTML mentah dan skrip akan dibuang.</small></div>
    <div class="field"><label for="image">Gambar (jpg/png/webp, maks. 2 MB, opsional)</label>
        @if($item->image_path)<p><img src="{{ asset('storage/'.$item->image_path) }}" alt="" style="max-height:90px"></p>@endif
        <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp"></div>
    <div class="field"><label for="sort_order">Urutan</label><input id="sort_order" type="number" min="0" name="sort_order" value="{{ old('sort_order', $item->sort_order ?? 0) }}" required></div>
    @include('partials.active-field')
    <button class="btn" type="submit">Simpan</button>
    <a class="btn btn-outline" href="{{ route('admin.materials.index') }}">Batal</a>
</form>
@endsection

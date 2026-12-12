@extends('layouts.admin')
@section('title', $item->exists ? 'Ubah Kuis' : 'Tambah Kuis')
@section('content')
<h1>{{ $item->exists ? 'Ubah' : 'Tambah' }} Kuis</h1>
<form class="form" method="POST" action="{{ $item->exists ? route('admin.quizzes.update', $item) : route('admin.quizzes.store') }}">
    @csrf @if($item->exists) @method('PUT') @endif
    <div class="field"><label for="material_id">Materi</label>
        @if($item->exists)
            <input type="text" value="{{ $item->material->title }}" disabled>
        @else
            <select id="material_id" name="material_id" required>
                <option value="">— Pilih materi —</option>
                @foreach($materials as $m)<option value="{{ $m->id }}" @selected(old('material_id') == $m->id)>{{ $m->title }}</option>@endforeach
            </select>
            @if($materials->isEmpty())<small class="muted">Semua materi sudah memiliki kuis.</small>@endif
        @endif
    </div>
    <div class="field"><label for="title">Judul kuis</label><input id="title" type="text" name="title" maxlength="150" value="{{ old('title', $item->title) }}" required></div>
    <div class="field"><label for="description">Deskripsi (opsional)</label><textarea id="description" name="description">{{ old('description', $item->description) }}</textarea></div>
    @include('partials.active-field')
    <button class="btn" type="submit">Simpan</button>
    <a class="btn btn-outline" href="{{ route('admin.quizzes.index') }}">Batal</a>
</form>
@endsection

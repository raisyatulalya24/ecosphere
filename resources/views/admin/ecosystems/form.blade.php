@extends('layouts.admin')
@section('title', $item->exists ? 'Ubah Ekosistem' : 'Tambah Ekosistem')
@section('content')
<h1>{{ $item->exists ? 'Ubah' : 'Tambah' }} Ekosistem</h1>
<form class="form wide" method="POST" enctype="multipart/form-data"
      action="{{ $item->exists ? route('admin.ecosystems.update', $item) : route('admin.ecosystems.store') }}">
    @csrf @if($item->exists) @method('PUT') @endif
    <div class="field"><label for="name">Nama</label><input id="name" type="text" name="name" maxlength="100" value="{{ old('name', $item->name) }}" required></div>
    @foreach(['location' => 'Lokasi (mis. Amazon, Kongo, Asia Tenggara)', 'climate' => 'Iklim', 'temperature_range' => 'Kisaran suhu'] as $f => $label)
        <div class="field"><label for="{{ $f }}">{{ $label }}</label><input id="{{ $f }}" type="text" name="{{ $f }}" value="{{ old($f, $item->$f) }}"></div>
    @endforeach
    @foreach(['description' => 'Deskripsi', 'characteristics' => 'Karakteristik', 'flora' => 'Flora', 'fauna' => 'Fauna', 'environment_conditions' => 'Kondisi lingkungan'] as $f => $label)
        <div class="field"><label for="{{ $f }}">{{ $label }} <small class="muted">(satu baris = satu butir)</small></label><textarea id="{{ $f }}" name="{{ $f }}" required>{{ old($f, $item->$f) }}</textarea></div>
    @endforeach
    <div class="field"><label for="image">Gambar (jpg/png/webp, maks. 2 MB, opsional)</label>
        @if($item->image_path)<p><img src="{{ asset('storage/'.$item->image_path) }}" alt="" style="max-height:90px"></p>@endif
        <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp"></div>
    @include('partials.active-field')
    <button class="btn" type="submit">Simpan</button>
    <a class="btn btn-outline" href="{{ route('admin.ecosystems.index') }}">Batal</a>
</form>
@endsection

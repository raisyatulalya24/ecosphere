@extends('layouts.admin')
@section('title', 'Kuis')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center"><h1>Kuis</h1>
    <a class="btn" href="{{ route('admin.quizzes.create') }}">+ Tambah</a></div>
<div class="table-wrap"><table class="table">
    <thead><tr><th>Kuis</th><th>Materi</th><th>Pertanyaan</th><th>Kunci</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse($items as $item)
        <tr><td>{{ $item->title }}</td><td>{{ $item->material->title }}</td><td>{{ $item->questions_count }}</td>
            <td>{{ $item->attempts_count > 0 ? '🔒 Terkunci' : 'Terbuka' }}</td>
            <td>@include('partials.toggle', ['type' => 'quizzes'])</td>
            <td class="actions-row">
                <a class="btn btn-sm" href="{{ route('admin.quizzes.show', $item) }}">Pertanyaan</a>
                <a class="btn btn-sm btn-outline" href="{{ route('admin.quizzes.edit', $item) }}">Ubah</a>
                <form class="inline" method="POST" action="{{ route('admin.quizzes.destroy', $item) }}" onsubmit="return confirm('Hapus kuis ini?')">
                    @csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
            </td></tr>
    @empty<tr><td colspan="6">Belum ada kuis.</td></tr>@endforelse
    </tbody></table></div>
@endsection

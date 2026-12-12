@extends('layouts.admin')
@section('title', $quiz->title)
@section('content')
<p class="crumbs"><a href="{{ route('admin.quizzes.index') }}">← Daftar kuis</a></p>
<h1>{{ $quiz->title }}</h1>
<p class="muted">Materi: {{ $quiz->material->title }} · Status: {{ $quiz->is_active ? 'Aktif' : 'Nonaktif' }}</p>
@if($locked)
    <div class="alert alert-info">🔒 Kuis ini sudah dikerjakan Student, sehingga pertanyaannya <strong>terkunci</strong> (tidak dapat ditambah, diubah, atau dihapus). Kuis hanya dapat dinonaktifkan.</div>
@endif
<h2>Pertanyaan ({{ $quiz->questions->count() }})</h2>
<div class="table-wrap"><table class="table">
    <thead><tr><th>#</th><th>Pertanyaan</th><th>Kunci</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse($quiz->questions as $q)
        <tr><td>{{ $q->sort_order }}</td><td>{{ $q->question }}</td><td>{{ $q->correct_option }}</td>
            <td class="actions-row">@unless($locked)
                <a class="btn btn-sm btn-outline" href="{{ route('admin.questions.edit', $q) }}">Ubah</a>
                <form class="inline" method="POST" action="{{ route('admin.questions.destroy', $q) }}" onsubmit="return confirm('Hapus pertanyaan ini?')">
                    @csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
            @endunless</td></tr>
    @empty<tr><td colspan="4">Belum ada pertanyaan. Kuis tanpa pertanyaan tidak tampil bagi Student.</td></tr>@endforelse
    </tbody></table></div>

@unless($locked)
    <h2 style="margin-top:1.6rem">Tambah Pertanyaan</h2>
    @include('admin.questions._fields', [
        'action' => route('admin.quizzes.questions.store', $quiz), 'method' => null,
        'question' => new \App\Models\QuizQuestion(['sort_order' => $quiz->questions->count() + 1]),
    ])
@endunless
@endsection

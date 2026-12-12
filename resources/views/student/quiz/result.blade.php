@extends('layouts.app')
@section('title', 'Hasil Kuis')
@section('content')
<div class="container">
    <div class="page-head">
        <h1>Hasil: {{ $attempt->quiz->title }}</h1>
        <div class="stat">{{ $attempt->score }} <small class="muted" style="font-size:1rem">/ 100</small></div>
        <p>Benar <strong>{{ $attempt->correct_count }}</strong> dari <strong>{{ $attempt->total_questions }}</strong> pertanyaan.</p>
        <div class="actions-row">
            <a class="btn btn-outline" href="{{ route('materials.show', $attempt->quiz->material->slug) }}">Kembali ke materi</a>
            @if($canRetry)<a class="btn" href="{{ route('quiz.show', $attempt->quiz->material->slug) }}">Ulangi Kuis</a>@endif
            <a class="btn btn-outline" href="{{ route('my.index', ['tab' => 'kuis']) }}">Riwayat Kuis</a>
        </div>
    </div>
    <h2>Pembahasan</h2>
    <div style="max-width:760px">
    @foreach($questions as $i => $q)
        @php($mine = $attempt->answers[$q->id] ?? null)
        <div class="q">
            <p><strong>{{ $i + 1 }}. {{ $q->question }}</strong></p>
            @foreach(['A','B','C','D'] as $L)
                <div class="opt @if($L === $q->correct_option) right @elseif($L === $mine) wrong @endif">
                    <span><strong>{{ $L }}.</strong> {{ $q->optionText($L) }}
                    @if($L === $mine) <em>(jawaban Anda)</em>@endif
                    @if($L === $q->correct_option) <em>✔ benar</em>@endif</span>
                </div>
            @endforeach
            @if(!$mine)<p class="error">Tidak dijawab (dihitung salah).</p>@endif
            <div class="expl"><strong>Penjelasan:</strong> {{ $q->explanation }}</div>
        </div>
    @endforeach
    </div>
</div>
@endsection

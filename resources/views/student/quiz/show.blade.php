@extends('layouts.app')
@section('title', $quiz->title)
@section('content')
<div class="container">
    <div class="page-head">
        <p class="crumbs"><a href="{{ route('materials.show', $material->slug) }}">← {{ $material->title }}</a></p>
        <h1>{{ $quiz->title }}</h1>
        @if($quiz->description)<p class="muted">{{ $quiz->description }}</p>@endif
    </div>
    <form method="POST" action="{{ route('quiz.submit', $material->slug) }}" style="max-width:760px">
        @csrf
        @foreach($questions as $i => $q)
            <div class="q">
                <fieldset>
                    <legend>{{ $i + 1 }}. {{ $q->question }}</legend>
                    @foreach(['A' => $q->option_a, 'B' => $q->option_b, 'C' => $q->option_c, 'D' => $q->option_d] as $letter => $text)
                        <div class="opt">
                            <input type="radio" id="q{{ $q->id }}{{ $letter }}" name="answers[{{ $q->id }}]" value="{{ $letter }}">
                            <label for="q{{ $q->id }}{{ $letter }}"><strong>{{ $letter }}.</strong> {{ $text }}</label>
                        </div>
                    @endforeach
                </fieldset>
            </div>
        @endforeach
        <button class="btn" type="submit">Kirim Jawaban</button>
    </form>
</div>
@endsection

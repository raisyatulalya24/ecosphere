@extends('layouts.admin')
@section('title', 'Ubah Pertanyaan')
@section('content')
<p class="crumbs"><a href="{{ route('admin.quizzes.show', $quiz) }}">← {{ $quiz->title }}</a></p>
<h1>Ubah Pertanyaan</h1>
@include('admin.questions._fields', ['action' => route('admin.questions.update', $question), 'method' => 'PUT'])
@endsection

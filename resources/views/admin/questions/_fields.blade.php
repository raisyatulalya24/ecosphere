<form class="form wide" method="POST" action="{{ $action }}">
    @csrf @if($method) @method($method) @endif
    <div class="field"><label for="question">Teks pertanyaan</label><textarea id="question" name="question" required>{{ old('question', $question->question) }}</textarea></div>
    @foreach(['a','b','c','d'] as $o)
        <div class="field"><label for="option_{{ $o }}">Opsi {{ strtoupper($o) }}</label>
            <input id="option_{{ $o }}" type="text" name="option_{{ $o }}" maxlength="255" value="{{ old('option_'.$o, $question->{'option_'.$o}) }}" required></div>
    @endforeach
    <div class="field"><label for="correct_option">Jawaban benar</label>
        <select id="correct_option" name="correct_option" required>
            @foreach(['A','B','C','D'] as $L)<option value="{{ $L }}" @selected(old('correct_option', $question->correct_option) === $L)>{{ $L }}</option>@endforeach
        </select></div>
    <div class="field"><label for="explanation">Penjelasan</label><textarea id="explanation" name="explanation" required>{{ old('explanation', $question->explanation) }}</textarea></div>
    <div class="field"><label for="sort_order">Urutan</label><input id="sort_order" type="number" min="0" name="sort_order" value="{{ old('sort_order', $question->sort_order ?? 0) }}" required></div>
    <button class="btn" type="submit">Simpan Pertanyaan</button>
</form>

<article class="card">
    <div class="thumb">
        @if($e->image_path)<img src="{{ asset('storage/'.$e->image_path) }}" alt="{{ $e->name }}" loading="lazy">@else{{ mb_substr($e->name, 0, 1) }}@endif
    </div>
    <h3><a href="{{ route('ecosystems.show', $e->slug) }}">{{ $e->name }}</a></h3>
    <p class="muted">{{ \Illuminate\Support\Str::limit($e->description, 110) }}</p>
    <a class="more" href="{{ route('ecosystems.show', $e->slug) }}">Lihat ekosistem →</a>
</article>

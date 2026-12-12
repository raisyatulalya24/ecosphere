<a class="photo-card" href="{{ route('ecosystems.show', $e->slug) }}">
    @include('partials.art', ['slug' => $e->slug, 'path' => $e->image_path, 'alt' => $e->name])
    <div class="photo-card-body">
        <h3>{{ $e->name }}</h3>
        <p>{{ \Illuminate\Support\Str::limit(preg_split('/\R/', $e->description)[0], 90) }}</p>
        <span class="photo-card-meta">@isset($e->sims_count){{ $e->sims_count }} simulasi · @endisset Jelajahi →</span>
    </div>
</a>

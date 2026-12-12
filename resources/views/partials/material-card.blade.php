<article class="card">
    <span class="tag">{{ $m->category->name }}</span>
    <h3><a href="{{ route('materials.show', $m->slug) }}">{{ $m->title }}</a></h3>
    <a class="more" href="{{ route('materials.show', $m->slug) }}">Baca materi →</a>
</article>

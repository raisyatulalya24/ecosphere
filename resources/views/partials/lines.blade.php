@php($__l = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $text)))))
@if(count($__l) > 1)
    <ul class="ticks">@foreach($__l as $line)<li>{{ $line }}</li>@endforeach</ul>
@else
    <p>{{ $__l[0] ?? '' }}</p>
@endif

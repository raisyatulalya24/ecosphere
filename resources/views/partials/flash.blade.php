@if(session('success'))<div class="alert alert-ok" role="status">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-bad" role="alert">{{ session('error') }}</div>@endif
@if(session('login_error'))<div class="alert alert-bad" role="alert">{{ session('login_error') }}</div>@endif
@if($errors->any() && !session('login_error'))
    <div class="alert alert-bad" role="alert"><strong>Mohon periksa kembali isian Anda:</strong>
        <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

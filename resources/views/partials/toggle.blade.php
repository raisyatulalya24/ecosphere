<form class="inline" method="POST" action="{{ route('admin.toggle', [$type, $item->id]) }}">
    @csrf @method('PATCH')
    <button class="btn btn-sm {{ $item->is_active ? '' : 'btn-outline' }}" type="submit" title="Klik untuk mengubah status">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</button>
</form>

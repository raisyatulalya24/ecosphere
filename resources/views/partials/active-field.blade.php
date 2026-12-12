<div class="field check">
    <input type="hidden" name="is_active" value="0">
    <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $item->is_active ?? true))>
    <label for="is_active">Aktif (tampil untuk Student)</label>
</div>

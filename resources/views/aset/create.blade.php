<div>
    <label for="departemen_id">Departemen:</label>
    <select id="departemen_id" name="departemen_id" required>
        <option value="">Ketik atau pilih departemen...</option>
        @foreach ($departemens as $d)
            <option value="{{ $d->id }}" {{ old('departemen_id') == $d->id ? 'selected' : '' }}>
                {{ $d->nama }}
            </option>
        @endforeach
    </select>
</div>

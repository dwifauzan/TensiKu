@props(['pasien', 'selected' => null])

<div>
    <label for="pengguna_id" class="mb-2 block font-semibold">Pasien</label>
    <select id="pengguna_id" name="pengguna_id" required
            aria-describedby="@error('pengguna_id') pengguna_id-error @enderror"
            @error('pengguna_id') aria-invalid="true" @enderror
            class="w-full rounded-xl border border-line px-4 py-3">
        <option value="">Pilih pasien</option>
        @foreach($pasien as $item)
            <option value="{{ $item->id }}" @selected(old('pengguna_id', $selected) == $item->id)>
                {{ $item->nama }} ({{ $item->email }})
            </option>
        @endforeach
    </select>
    @error('pengguna_id')
        <p id="pengguna_id-error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

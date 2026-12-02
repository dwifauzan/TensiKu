@php
    $waktuUkur = old('waktu_ukur', isset($pengukuran) ? $pengukuran->waktu_ukur->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i'));
@endphp

<x-pasien-select :pasien="$pasien" :selected="$pengukuran->pengguna_id ?? null" />

<div>
    <label for="waktu_ukur" class="mb-2 block font-semibold">Waktu Ukur</label>
    <input type="datetime-local" id="waktu_ukur" name="waktu_ukur" value="{{ $waktuUkur }}"
           required
           aria-describedby="waktu_ukur-help @error('waktu_ukur') waktu_ukur-error @enderror"
           @error('waktu_ukur') aria-invalid="true" @enderror
           class="w-full rounded-xl border border-line px-4 py-3">
    <p id="waktu_ukur-help" class="mt-1 text-sm text-muted">Tanggal dan jam saat tensi diukur.</p>
    @error('waktu_ukur')
        <p id="waktu_ukur-error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

@foreach([
    'sistolik' => ['Sistolik (mmHg)', '120', 'Angka atas di alat tensi, 70–250.', 70, 250, true],
    'diastolik' => ['Diastolik (mmHg)', '80', 'Angka bawah di alat tensi, 40–150.', 40, 150, true],
    'nadi' => ['Nadi (bpm, opsional)', '72', 'Detak jantung per menit jika alat menampilkannya.', 30, 220, false],
] as $field => [$label, $contoh, $petunjuk, $min, $max, $wajib])
    <div>
        <label for="{{ $field }}" class="mb-2 block font-semibold">{{ $label }}</label>
        <input type="number" id="{{ $field }}" name="{{ $field }}" placeholder="Contoh: {{ $contoh }}"
               min="{{ $min }}" max="{{ $max }}" inputmode="numeric"
               value="{{ old($field, $pengukuran->$field ?? '') }}"
               @if($wajib) required @endif
               aria-describedby="{{ $field }}-help @error($field) {{ $field }}-error @enderror"
               @error($field) aria-invalid="true" @enderror
               class="w-full rounded-xl border border-line px-4 py-3">
        <p id="{{ $field }}-help" class="mt-1 text-sm text-muted">{{ $petunjuk }}</p>
        @error($field)
            <p id="{{ $field }}-error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
@endforeach

<div>
    <label for="catatan" class="mb-2 block font-semibold">Catatan (opsional)</label>
    <textarea id="catatan" name="catatan" rows="3" placeholder="Contoh: Setelah olahraga pagi"
              aria-describedby="catatan-help @error('catatan') catatan-error @enderror"
              @error('catatan') aria-invalid="true" @enderror
              class="w-full rounded-xl border border-line px-4 py-3">{{ old('catatan', $pengukuran->catatan ?? '') }}</textarea>
    <p id="catatan-help" class="mt-1 text-sm text-muted">Kondisi saat mengukur, jika perlu.</p>
    @error('catatan')
        <p id="catatan-error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

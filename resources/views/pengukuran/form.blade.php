<div class="space-y-5">
    <div>
        <label for="waktu_ukur" class="mb-2 block text-sm font-semibold">Tanggal dan waktu pengukuran</label>
        <input id="waktu_ukur" name="waktu_ukur" type="datetime-local" required
               value="{{ old('waktu_ukur', isset($pengukuran) ? $pengukuran->waktu_ukur->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"
               max="{{ now()->format('Y-m-d\TH:i') }}"
               class="w-full rounded-xl border border-line bg-white px-4 py-3">
        @error('waktu_ukur') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="sistolik" class="mb-2 block text-sm font-semibold">Sistolik (mmHg)</label>
            <input id="sistolik" name="sistolik" type="number" min="70" max="250" required
                   value="{{ old('sistolik', $pengukuran->sistolik ?? '') }}"
                   placeholder="Contoh: 120" class="w-full rounded-xl border border-line bg-white px-4 py-3">
            @error('sistolik') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="diastolik" class="mb-2 block text-sm font-semibold">Diastolik (mmHg)</label>
            <input id="diastolik" name="diastolik" type="number" min="40" max="150" required
                   value="{{ old('diastolik', $pengukuran->diastolik ?? '') }}"
                   placeholder="Contoh: 80" class="w-full rounded-xl border border-line bg-white px-4 py-3">
            @error('diastolik') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="nadi" class="mb-2 block text-sm font-semibold">Nadi (bpm) <span class="font-normal text-muted">– opsional</span></label>
        <input id="nadi" name="nadi" type="number" min="30" max="220"
               value="{{ old('nadi', $pengukuran->nadi ?? '') }}"
               placeholder="Contoh: 75" class="w-full rounded-xl border border-line bg-white px-4 py-3">
        @error('nadi') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="catatan" class="mb-2 block text-sm font-semibold">Catatan <span class="font-normal text-muted">– opsional</span></label>
        <textarea id="catatan" name="catatan" rows="3" maxlength="2000"
                  placeholder="Contoh: Pengukuran setelah istirahat 5 menit"
                  class="w-full rounded-xl border border-line bg-white px-4 py-3">{{ old('catatan', $pengukuran->catatan ?? '') }}</textarea>
        @error('catatan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="rounded-xl bg-blue-50 p-4 text-sm text-blue-800">
        Status tekanan darah akan dihitung otomatis berdasarkan nilai sistolik dan diastolik. Tekanan darah rendah (hipotensi) ditandai jika sistolik di bawah 90 mmHg atau diastolik di bawah 60 mmHg.
    </div>

    <div class="flex flex-wrap gap-3">
        <button type="submit" class="rounded-xl bg-cuff px-5 py-3 font-semibold text-white">Simpan Pengukuran</button>
        <a href="{{ route('pengukuran.index') }}" class="rounded-xl border border-line bg-white px-5 py-3 font-semibold">Batal</a>
    </div>
</div>

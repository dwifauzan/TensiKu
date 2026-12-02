<x-layouts.app title="Pengukuran">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold">Pengukuran Tensi</h1>
            <p class="mt-2 text-muted">{{ auth()->user()->isNakes() ? 'Riwayat tekanan darah pasien.' : 'Riwayat tekanan darahmu.' }}</p>
        </div>

        @if(auth()->user()->isNakes())
            <a href="{{ route('pengukuran.create') }}"
               class="rounded-xl bg-cuff px-5 py-3 text-white font-semibold">
                + Tambah Pengukuran
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="mt-5 rounded-xl bg-green-100 p-4 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="mt-8">
        @forelse($pengukuran as $item)
            @php
                $warnaStatus = [
                    'bg-status-normal text-white' => $item->status === 'normal',
                    'bg-status-meningkat text-ink' => $item->status === 'meningkat',
                    'bg-status-hipertensi-1 text-white' => $item->status === 'hipertensi_1',
                    'bg-status-hipertensi-2 text-white' => $item->status === 'hipertensi_2',
                ];
            @endphp

            <div class="mb-4 rounded-xl border border-line bg-white p-5">
                <div class="flex justify-between gap-4">
                    <div>
                        <h3 class="text-2xl font-bold">
                            {{ $item->sistolik }}/{{ $item->diastolik }}
                            <span class="text-sm font-normal text-muted">mmHg</span>
                        </h3>
                        @if(auth()->user()->isNakes())
                            <p class="text-sm font-semibold">Pasien: {{ $item->pengguna->nama }}</p>
                        @endif
                        <p class="text-sm text-muted">{{ $item->waktu_ukur->format('d-m-Y H:i') }}</p>
                        <p class="text-sm text-muted">Nadi: {{ $item->nadi ? $item->nadi.' bpm' : '-' }}</p>

                        @if($item->catatan)
                            <p class="mt-2">{{ $item->catatan }}</p>
                        @endif
                    </div>

                    <span @class(['self-start rounded-full px-3 py-1 text-xs font-semibold', ...$warnaStatus])>
                        {{ $item->status_label }}
                    </span>
                </div>

                <div class="mt-4 flex flex-wrap gap-2">
                    <button type="button"
                            onclick="document.getElementById('detail-{{ $item->id }}').showModal()"
                            class="rounded-lg bg-paper px-4 py-2 font-semibold">
                        Lihat Detail
                    </button>

                    @if(auth()->user()->isNakes())
                    <a href="{{ route('pengukuran.edit', $item) }}"
                       class="rounded-lg bg-blue-100 px-4 py-2 text-blue-700">
                        Edit
                    </a>

                    <form action="{{ route('pengukuran.destroy', $item) }}" method="POST"
                          onsubmit="return confirm('Hapus pengukuran ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="rounded-lg bg-red-100 px-4 py-2 text-red-700">
                            Hapus
                        </button>
                    </form>
                    @endif
                </div>
            </div>

            <dialog id="detail-{{ $item->id }}" aria-labelledby="detail-{{ $item->id }}-judul"
                    class="m-auto w-full max-w-md rounded-xl p-6 backdrop:bg-black/40">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm text-muted">Detail Pengukuran</p>
                        <h2 id="detail-{{ $item->id }}-judul" class="text-3xl font-bold">
                            {{ $item->sistolik }}/{{ $item->diastolik }}
                            <span class="text-sm font-normal text-muted">mmHg</span>
                        </h2>
                    </div>

                    <span @class(['rounded-full px-3 py-1 text-xs font-semibold', ...$warnaStatus])>
                        {{ $item->status_label }}
                    </span>
                </div>

                <p class="mt-4 rounded-lg bg-paper p-3 text-sm">{{ \App\Models\Pengukuran::KETERANGAN_STATUS[$item->status] }}</p>

                <dl class="mt-4 grid grid-cols-2 gap-3 text-sm">
                    @if(auth()->user()->isNakes())
                        <dt class="text-muted">Pasien</dt>
                        <dd class="font-semibold">{{ $item->pengguna->nama }}</dd>
                    @endif
                    <dt class="text-muted">Waktu ukur</dt>
                    <dd class="font-semibold">{{ $item->waktu_ukur->format('d-m-Y, H:i') }}</dd>
                    <dt class="text-muted">Sistolik (angka atas)</dt>
                    <dd class="font-semibold">{{ $item->sistolik }} mmHg</dd>
                    <dt class="text-muted">Diastolik (angka bawah)</dt>
                    <dd class="font-semibold">{{ $item->diastolik }} mmHg</dd>
                    <dt class="text-muted">Nadi</dt>
                    <dd class="font-semibold">{{ $item->nadi ? $item->nadi.' bpm' : '-' }}</dd>
                    <dt class="text-muted">Catatan</dt>
                    <dd class="font-semibold">{{ $item->catatan ?: '-' }}</dd>
                </dl>

                <h3 class="mt-6 font-bold">Obat saat pengukuran</h3>
                @forelse($item->obatSaatDiukur() as $obat)
                    <div class="mt-2 rounded-lg border border-line p-3 text-sm">
                        <p class="font-semibold">{{ $obat->nama_obat }} &middot; {{ $obat->dosis }}</p>
                        <p class="text-muted">{{ $obat->frekuensi ?? '-' }}, {{ $obat->waktu_minum ?? '-' }} &middot; {{ $obat->aturan_pakai }}</p>
                    </div>
                @empty
                    <p class="mt-2 text-sm text-muted">Tidak ada obat tercatat pada tanggal ini.</p>
                @endforelse

                <h3 class="mt-6 font-bold">Tips untuk kondisi ini</h3>
                @forelse(($tipsPerKategori[$item->status] ?? collect())->take(3) as $tip)
                    <a href="{{ route('tips.show', $tip) }}"
                       class="mt-2 block rounded-lg border border-line p-3 text-sm font-semibold hover:bg-paper">
                        {{ $tip->judul }}
                    </a>
                @empty
                    <p class="mt-2 text-sm text-muted">Belum ada tips untuk kondisi ini.</p>
                @endforelse

                <div class="mt-6 flex items-center justify-between">
                    <a href="{{ route('tips.index', ['kategori' => $item->status]) }}"
                       class="text-sm font-semibold text-blue-700">
                        Lihat semua tips
                    </a>

                    <form method="dialog">
                        <button class="rounded-lg bg-cuff px-4 py-2 font-semibold text-white">Tutup</button>
                    </form>
                </div>
            </dialog>
        @empty
            <div class="rounded-xl border border-line bg-white p-8 text-center">
                {{ auth()->user()->isNakes() ? 'Belum ada pengukuran. Silakan tambahkan hasil tensi pasien.' : 'Belum ada pengukuran dari tenaga kesehatan.' }}
            </div>
        @endforelse
    </div>
</x-layouts.app>

<x-layouts.app title="Pengukuran Tekanan Darah">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold">Pengukuran Tekanan Darah</h1>
            <p class="mt-2 text-muted">Catat dan pantau perubahan tekanan darahmu.</p>
        </div>
        <a href="{{ route('pengukuran.create') }}" class="rounded-xl bg-cuff px-5 py-3 font-semibold text-white">+ Tambah Pengukuran</a>
    </div>

    @if(session('success'))
        <div class="mt-5 rounded-xl bg-green-100 p-4 text-green-700">{{ session('success') }}</div>
    @endif

    <section class="mt-8 rounded-2xl border border-line bg-white p-5">
        <h2 class="text-xl font-bold">Grafik Tren Tekanan Darah</h2>
        <p class="mt-1 text-sm text-muted">Perbandingan nilai sistolik dan diastolik berdasarkan waktu pengukuran.</p>
        @if($grafik->isNotEmpty())
            <div class="mt-5"><canvas id="grafikTekananDarah" height="110"></canvas></div>
        @else
            <p class="mt-5 rounded-xl bg-paper p-6 text-center text-muted">Belum ada data untuk ditampilkan pada grafik.</p>
        @endif
    </section>

    <div class="mt-8 flex items-center justify-between">
        <h2 class="text-xl font-bold">Riwayat Pengukuran</h2>
        <span class="text-sm text-muted">{{ $pengukuran->count() }} data</span>
    </div>

    <div class="mt-4 space-y-4">
        @forelse($pengukuran as $item)
            <article class="rounded-2xl border border-line bg-white p-5">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="text-sm text-muted">{{ $item->waktu_ukur->translatedFormat('d F Y, H:i') }}</p>
                        <div class="mt-2 flex flex-wrap items-baseline gap-2">
                            <span class="text-2xl font-bold">{{ $item->sistolik }}/{{ $item->diastolik }}</span>
                            <span class="text-sm text-muted">mmHg</span>
                        </div>
                        @if($item->nadi)
                            <p class="mt-1 text-sm text-muted">Nadi: {{ $item->nadi }} bpm</p>
                        @endif
                    </div>
                    <span class="rounded-full px-3 py-1 text-xs font-bold {{ $item->warnaStatus() }}">{{ $item->namaStatus() }}</span>
                </div>
                @if($item->catatan)
                    <p class="mt-3 text-sm text-muted">Catatan: {{ $item->catatan }}</p>
                @endif
                <div class="mt-4 flex gap-2 border-t border-line pt-4">
                    <a href="{{ route('pengukuran.edit', $item) }}" class="rounded-lg bg-blue-100 px-4 py-2 text-sm font-semibold text-blue-700">Edit</a>
                    <form action="{{ route('pengukuran.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pengukuran ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-lg bg-red-100 px-4 py-2 text-sm font-semibold text-red-700">Hapus</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-line bg-white p-8 text-center">
                <p class="font-semibold">Belum ada riwayat pengukuran.</p>
                <p class="mt-2 text-sm text-muted">Tambahkan pengukuran pertama untuk mulai memantau tekanan darah.</p>
            </div>
        @endforelse
    </div>

    @if($grafik->isNotEmpty())
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const dataPengukuran = @json($grafikData);

            new Chart(document.getElementById('grafikTekananDarah'), {
                type: 'line',
                data: {
                    labels: dataPengukuran.map(item => item.tanggal),
                    datasets: [
                        { label: 'Sistolik', data: dataPengukuran.map(item => item.sistolik), borderColor: '#c2372b', backgroundColor: '#c2372b', tension: 0.3 },
                        { label: 'Diastolik', data: dataPengukuran.map(item => item.diastolik), borderColor: '#1e3a5f', backgroundColor: '#1e3a5f', tension: 0.3 }
                    ]
                },
                options: { responsive: true, interaction: { intersect: false, mode: 'index' }, scales: { y: { beginAtZero: false, title: { display: true, text: 'mmHg' } } } }
            });
        </script>
    @endif
</x-layouts.app>

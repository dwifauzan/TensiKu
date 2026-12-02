<x-layouts.app title="Tambah Pengukuran">
    <h1 class="text-3xl font-bold">Tambah Pengukuran</h1>
    <p class="mt-2 text-muted">Masukkan angka dari alat tensi. Status tekanan darah dihitung otomatis.</p>

    <form action="{{ route('pengukuran.store') }}" method="POST"
          class="mt-8 space-y-5 rounded-xl border border-line bg-white p-6">
        @csrf

        @include('pengukuran.form')

        <button type="submit"
                class="rounded-xl bg-cuff px-5 py-3 text-white font-semibold">
            Simpan Pengukuran
        </button>

        <a href="{{ route('pengukuran.index') }}"
           class="ml-3 text-muted">Batal</a>
    </form>
</x-layouts.app>

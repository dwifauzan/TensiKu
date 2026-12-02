<x-layouts.app title="Tambah Pengukuran">
    <div class="max-w-2xl">
        <h1 class="text-3xl font-bold">Tambah Pengukuran</h1>
        <p class="mt-2 text-muted">Masukkan hasil pengukuran tekanan darahmu.</p>
        <form action="{{ route('pengukuran.store') }}" method="POST" class="mt-8 rounded-2xl border border-line bg-white p-6">
            @csrf
            @include('pengukuran.form')
        </form>
    </div>
</x-layouts.app>

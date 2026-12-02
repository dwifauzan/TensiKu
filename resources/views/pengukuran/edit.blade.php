<x-layouts.app title="Edit Pengukuran">
    <div class="max-w-2xl">
        <h1 class="text-3xl font-bold">Edit Pengukuran</h1>
        <p class="mt-2 text-muted">Perbarui data. Status akan dihitung ulang setelah disimpan.</p>
        <form action="{{ route('pengukuran.update', $pengukuran) }}" method="POST" class="mt-8 rounded-2xl border border-line bg-white p-6">
            @csrf
            @method('PUT')
            @include('pengukuran.form')
        </form>
    </div>
</x-layouts.app>

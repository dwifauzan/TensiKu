<?php

namespace App\Http\Controllers;

use App\Models\Pengukuran;
use App\Models\Tip;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PengukuranController extends Controller
{
    public function index()
    {
        $pengukuran = auth()->user()->isNakes()
            ? Pengukuran::query()
            : auth()->user()->pengukuran();

        $pengukuran = $pengukuran->with('pengguna.obat')->latest('waktu_ukur')->get();

        $tipsPerKategori = Tip::whereNotNull('kategori')->latest()->get()->groupBy('kategori');

        return view('pengukuran.index', compact('pengukuran', 'tipsPerKategori'));
    }

    public function create()
    {
        abort_unless(auth()->user()->isNakes(), 403);

        return view('pengukuran.create', ['pasien' => User::pasien()->orderBy('nama')->get()]);
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->isNakes(), 403);

        Pengukuran::create($this->validasi($request));

        return redirect()->route('pengukuran.index')
            ->with('success', 'Pengukuran berhasil disimpan.');
    }

    public function edit(Pengukuran $pengukuran)
    {
        abort_unless(auth()->user()->isNakes(), 403);

        return view('pengukuran.edit', [
            'pengukuran' => $pengukuran,
            'pasien' => User::pasien()->orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, Pengukuran $pengukuran)
    {
        abort_unless(auth()->user()->isNakes(), 403);

        $pengukuran->update($this->validasi($request));

        return redirect()->route('pengukuran.index')
            ->with('success', 'Pengukuran berhasil diperbarui.');
    }

    public function destroy(Pengukuran $pengukuran)
    {
        abort_unless(auth()->user()->isNakes(), 403);

        $pengukuran->delete();

        return redirect()->route('pengukuran.index')
            ->with('success', 'Pengukuran berhasil dihapus.');
    }

    /**
     * @return array{pengguna_id: int, waktu_ukur: string, sistolik: int, diastolik: int, nadi: ?int, catatan: ?string}
     */
    private function validasi(Request $request): array
    {
        return $request->validate([
            'pengguna_id' => ['required', Rule::in(User::pasien()->pluck('id'))],
            'waktu_ukur' => 'required|date',
            'sistolik' => 'required|integer|between:70,250',
            'diastolik' => 'required|integer|between:40,150|lt:sistolik',
            'nadi' => 'nullable|integer|between:30,220',
            'catatan' => 'nullable|string',
        ]);
    }
}

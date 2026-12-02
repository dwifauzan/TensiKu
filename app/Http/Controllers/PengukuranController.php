<?php

namespace App\Http\Controllers;

use App\Models\Pengukuran;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;



class PengukuranController extends Controller
{
    public function index(): View
    {
        /** @var User $user */
        $user = Auth::user();

        $pengukuran = $user->pengukuran()
            ->orderByDesc('waktu_ukur')
            ->get();

        $grafik = $pengukuran->sortBy('waktu_ukur')->values();

        $grafikData = $grafik->map(function ($item) {
            return [
                'tanggal' => $item->waktu_ukur->format('d/m H:i'),
                'sistolik' => $item->sistolik,
                'diastolik' => $item->diastolik,
            ];
        })->values();

    return view('pengukuran.index', compact('pengukuran', 'grafik', 'grafikData'));
    }

    public function create(): View
    {
        return view('pengukuran.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        $data['status'] = Pengukuran::tentukanStatus($data['sistolik'], $data['diastolik']);

        /** @var User $user */
        $user = Auth::user();

        $user->pengukuran()->create($data);

        return redirect()->route('pengukuran.index')
            ->with('success', 'Pengukuran tekanan darah berhasil disimpan.');
    }

    public function edit(Pengukuran $pengukuran): View
    {
        $this->pastikanPemilik($pengukuran);

        return view('pengukuran.edit', compact('pengukuran'));
    }

    public function update(Request $request, Pengukuran $pengukuran): RedirectResponse
    {
        $this->pastikanPemilik($pengukuran);

        $data = $this->validasi($request);
        $data['status'] = Pengukuran::tentukanStatus($data['sistolik'], $data['diastolik']);
        $pengukuran->update($data);

        return redirect()->route('pengukuran.index')
            ->with('success', 'Pengukuran berhasil diperbarui.');
    }

    public function destroy(Pengukuran $pengukuran): RedirectResponse
    {
        $this->pastikanPemilik($pengukuran);
        $pengukuran->delete();

        return redirect()->route('pengukuran.index')
            ->with('success', 'Riwayat pengukuran berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'waktu_ukur' => ['required', 'date', 'before_or_equal:now'],
            'sistolik' => ['required', 'integer', 'between:70,250'],
            'diastolik' => ['required', 'integer', 'between:40,150'],
            'nadi' => ['nullable', 'integer', 'between:30,220'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ], [
            'waktu_ukur.before_or_equal' => 'Waktu pengukuran tidak boleh melebihi waktu sekarang.',
            'sistolik.between' => 'Sistolik harus berada pada rentang 70–250 mmHg.',
            'diastolik.between' => 'Diastolik harus berada pada rentang 40–150 mmHg.',
            'nadi.between' => 'Nadi harus berada pada rentang 30–220 bpm.',
        ]);
    }

    private function pastikanPemilik(Pengukuran $pengukuran): void
    {
        abort_unless($pengukuran->pengguna_id === Auth::id(), 403);
    }
}

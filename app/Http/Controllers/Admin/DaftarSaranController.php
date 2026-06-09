<?php

namespace App\Http\Controllers\Admin;

use App\Models\Saran;
use App\Models\Klasifikasi;
use App\Models\Departemen;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DaftarSaranController extends Controller
{
    public function index(Request $request)
    {
        $departemenFilter = $request->input('departemen_id');

        $saran = Saran::query()
            ->with(['user', 'departemen', 'klasifikasiTerbaru'])
            ->when($departemenFilter, function ($query) use ($departemenFilter) {
                $query->where('departemen_id', $departemenFilter);
            })
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $departemen = Departemen::query()->orderBy('id')->get();

        return view('pages.admin.daftarSaran.index', compact('saran', 'departemen', 'departemenFilter'));
    }

    public function edit(Saran $daftarSaran)
    {
        $daftarSaran->load([
            'user',
            'departemen',
            'klasifikasiTerbaru',
            'klasifikasi' => fn ($query) => $query->orderByDesc('created_at'),
        ]);

        $departemen = Departemen::query()->orderBy('id')->get();

        return view('pages.admin.daftarSaran.edit', compact('daftarSaran', 'departemen'));
    }

    public function update(Request $request, Saran $daftarSaran)
    {
        $validated = $request->validate([
            'departemen_id' => ['required', 'exists:departemen,id'],
        ]);

        $departemenId = (int) $validated['departemen_id'];
        $label = $this->mapDepartemenIdToLabel($departemenId);

        $daftarSaran->departemen_id = $departemenId;
        $daftarSaran->save();

        $klasifikasi = $daftarSaran->klasifikasiTerbaru;
        if ($klasifikasi) {
            $klasifikasi->update(['label' => $label ?? '-']);
        } else {
            Klasifikasi::create([
                'saran_id' => $daftarSaran->id,
                'model' => 'admin',
                'label' => $label ?? '-',
            ]);
        }

        return redirect()
            ->route('admin.daftarSaran.edit', $daftarSaran)
            ->with('success', 'Departemen saran berhasil diperbarui.');
    }

    public function destroy(Saran $daftarSaran)
    {
        $daftarSaran->delete();

        return redirect()
            ->route('admin.daftarSaran.index')
            ->with('success', 'Saran berhasil dihapus.');
    }

    /**
     * Mapping ID departemen ke label klasifikasi.
     *
     * Sarana Prasarana = 1 (Fasilitas)
     * Pendidikan = 2 (Akademik)
     * Manajemen (Tata Pamong, Tata Kelola, Kepemimpinan) = 3 (TU)
     * Kemahasiswaan = 4 (Kemahasiswaan)
     * Keuangan = 5 (Keuangan)
     */
    private function mapDepartemenIdToLabel(int $departemenId): ?string
    {
        $map = [
            1 => 'Sarana Prasarana',
            2 => 'Pendidikan',
            3 => 'Manajemen (Tata Pamong, Tata Kelola, Kepemimpinan)',
            4 => 'Kemahasiswaan',
            5 => 'Keuangan',
        ];

        return $map[$departemenId] ?? null;
    }
}

<?php

namespace App\Http\Controllers\Staff;

use App\Models\Saran;
use App\Models\Departemen;
use App\Models\Klasifikasi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class KelolaSaranController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        if (! $user || ! $user->pegawai || $user->pegawai->jenis_pegawai !== 'staff') {
            abort(403, 'Hanya staff yang dapat mengakses halaman ini.');
        }

        $departemenId = $user->pegawai->departemen_id;
        $statusFilter = $request->input('status');

        $saran = Saran::query()
            ->with(['user', 'departemen', 'klasifikasiTerbaru'])
            ->where('departemen_id', $departemenId)
            ->when(
                $statusFilter && in_array($statusFilter, ['new', 'processing', 'completed'], true),
                fn ($query) => $query->where('status', $statusFilter)
            )
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('pages.staff.kelolaSaran.index', compact('saran', 'statusFilter'));
    }

    public function show(Saran $saran)
    {
        $user = Auth::user();

        if (! $user || ! $user->pegawai || $user->pegawai->jenis_pegawai !== 'staff') {
            abort(403, 'Hanya staff yang dapat mengakses halaman ini.');
        }

        $pegawaiDepartemenId = $user->pegawai->departemen_id;

        // Izinkan staff melihat saran yang:
        // - departemennya sama dengan staff, atau
        // - belum memiliki departemen (null), misalnya hasil klasifikasi belum tersedia
        if (! is_null($saran->departemen_id) && $saran->departemen_id !== $pegawaiDepartemenId) {
            abort(403, 'Anda tidak berhak melihat saran dari departemen lain.');
        }

        return view('pages.staff.kelolaSaran.show', compact('saran'));
    }

    public function edit(Saran $saran)
    {
        $user = Auth::user();

        if (! $user || ! $user->pegawai || $user->pegawai->jenis_pegawai !== 'staff') {
            abort(403, 'Hanya staff yang dapat mengakses halaman ini.');
        }

        $pegawaiDepartemenId = $user->pegawai->departemen_id;

        if (! is_null($saran->departemen_id) && $saran->departemen_id !== $pegawaiDepartemenId) {
            abort(403, 'Anda tidak berhak mengelola saran dari departemen lain.');
        }

        $saran->load(['user', 'departemen', 'klasifikasiTerbaru']);

        $departemen = Departemen::query()->orderBy('id')->get();

        return view('pages.staff.kelolaSaran.edit', compact('saran', 'departemen'));
    }

    public function updateDepartemen(Request $request, Saran $saran)
    {
        $user = Auth::user();

        if (! $user || ! $user->pegawai || $user->pegawai->jenis_pegawai !== 'staff') {
            abort(403, 'Hanya staff yang dapat mengubah departemen saran.');
        }

        $pegawaiDepartemenId = $user->pegawai->departemen_id;

        if (! is_null($saran->departemen_id) && $saran->departemen_id !== $pegawaiDepartemenId) {
            abort(403, 'Anda tidak berhak mengelola saran dari departemen lain.');
        }

        $validated = $request->validate([
            'departemen_id' => ['nullable', Rule::exists('departemen', 'id')],
        ]);

        $departemenId = $validated['departemen_id'] ? (int) $validated['departemen_id'] : null;
        $label = $departemenId ? $this->mapDepartemenIdToLabel($departemenId) : '-';

        $saran->departemen_id = $departemenId;
        $saran->save();

        $klasifikasi = $saran->klasifikasiTerbaru;
        if ($klasifikasi) {
            $klasifikasi->update(['label' => $label]);
        } else {
            Klasifikasi::create([
                'saran_id' => $saran->id,
                'model' => 'staff',
                'label' => $label,
            ]);
        }

        return redirect()
            ->route('staff.kelolaSaran.index')
            ->with('success', 'Departemen saran berhasil diperbarui.');
    }

    public function update(Request $request, Saran $saran)
    {
        $user = Auth::user();

        if (! $user || ! $user->pegawai || $user->pegawai->jenis_pegawai !== 'staff') {
            abort(403, 'Hanya staff yang dapat mengubah saran.');
        }

        $pegawaiDepartemenId = $user->pegawai->departemen_id;

        // Izinkan update untuk saran dengan departemen yang sama
        // atau yang belum memiliki departemen (null)
        if (! is_null($saran->departemen_id) && $saran->departemen_id !== $pegawaiDepartemenId) {
            abort(403, 'Anda tidak berhak mengelola saran dari departemen lain.');
        }

        $allowedStatuses = match ($saran->status) {
            'new' => ['new', 'processing', 'completed'],
            'processing' => ['processing', 'completed'],
            'completed' => ['completed'],
            default => [$saran->status],
        };

        $validated = $request->validate([
            'status' => ['required', Rule::in($allowedStatuses)],
            'response_text' => ['nullable', 'string', 'max:5000'],
            'response_photo' => ['nullable', 'image', 'max:2048'],
        ]);

        $saran->status = $validated['status'];
        $saran->response_text = $validated['response_text'] ?? null;

        if ($request->hasFile('response_photo')) {
            $responsePhotoPath = $request->file('response_photo')->store('saran-responses', 'public');
            $saran->response_photo = $responsePhotoPath;
        }

        $saran->save();

        return redirect()
            ->route('staff.kelolaSaran.index')
            ->with('success', 'Tanggapan dan status saran berhasil disimpan.');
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

<?php

namespace App\Http\Controllers\Staff;

use App\Models\Saran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class KelolaSaranController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (! $user || ! $user->pegawai || $user->pegawai->jenis_pegawai !== 'staff') {
            abort(403, 'Hanya staff yang dapat mengakses halaman ini.');
        }

        $departemenId = $user->pegawai->departemen_id;

        $saran = Saran::query()
            ->with(['user', 'departemen', 'klasifikasiTerbaru'])
            ->where('departemen_id', $departemenId)
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('pages.staff.kelolaSaran.index', compact('saran'));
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

        $validated = $request->validate([
            'status' => ['required', Rule::in(['new', 'processing', 'completed'])],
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
            ->route('staff.kelolaSaran.show', $saran)
            ->with('success', 'Tanggapan saran berhasil disimpan.');
    }
}

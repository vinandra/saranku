<?php

namespace App\Http\Controllers\Staff;

use App\Models\Saran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class DaftarSaranController extends Controller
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

        return view('pages.staff.daftarSaran.index', compact('saran'));
    }

    public function update(Request $request, Saran $daftarSaran)
    {
        $request->validate([
            'status' => ['required', Rule::in(['new', 'processing', 'completed'])]
        ]);

        $user = Auth::user();

        if (! $user || ! $user->pegawai || $user->pegawai->jenis_pegawai !== 'staff') {
            abort(403, 'Hanya staff yang dapat mengubah status saran.');
        }

        $pegawaiDepartemenId = $user->pegawai->departemen_id;

        if ($daftarSaran->departemen_id !== $pegawaiDepartemenId) {
            abort(403, 'Anda tidak berhak mengelola saran dari departemen lain.');
        }

        $daftarSaran->status = $request->input('status');
        $daftarSaran->save();

        return redirect()
            ->route('staff.daftarSaran.index')
            ->with('success', 'Status saran berhasil diperbarui.');
    }
}

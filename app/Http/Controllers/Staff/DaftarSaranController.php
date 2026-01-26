<?php

namespace App\Http\Controllers\Staff;

use App\Models\Saran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;

class DaftarSaranController extends Controller
{
    public function index()
    {
        $staffType = optional(auth()->user()->staff)->jenis_staff;

        $labelMap = [
            'fasilitas' => 'Sarana Prasarana',
            'akademik' => 'Pendidikan',
            'tu' => 'Manajemen (Tata Pamong, Tata Kelola, Kepemimpinan)',
            'kemahasiswaan' => 'Kemahasiswaan',
            'keuangan' => 'Keuangan',
            'umum' => 'Manajemen (Tata Pamong, Tata Kelola, Kepemimpinan)',
        ];

        $saran = Saran::query()
            ->when(
                $staffType && isset($labelMap[$staffType]),
                fn($query) => $query->where('label', $labelMap[$staffType])
            )
            ->orderByDesc('created_at')
            ->paginate(10);

        $viewMap = [
            'fasilitas' => 'pages.staff.daftarSaran.index',
            'akademik' => 'pages.staff.daftarSaran.index',
            'tu' => 'pages.staff.daftarSaran.index',
            'kemahasiswaan' => 'pages.staff.daftarSaran.index',
            'keuangan' => 'pages.staff.daftarSaran.index',
        ];

        $view = $viewMap[$staffType] ?? 'pages.staff.daftarSaran.index';

        return view($view, compact('saran'));
    }

    public function update(Request $request, Saran $daftar_questionnaire)
    {
        $request->validate([
            'status' => ['required', Rule::in(['new', 'processing', 'completed'])]
        ]);

        $daftar_questionnaire->update([
            'status' => $request->string('status')
        ]);

        $staffType = optional(auth()->user()->staff)->jenis_staff;

        $routeMap = [
            'fasilitas' => 'fasilitas.daftarSaran.index',
            'akademik' => 'akademik.daftarSaran.index',
            'tu' => 'tu.daftarSaran.index',
            'kemahasiswaan' => 'kemahasiswaan.daftarSaran.index',
            'keuangan' => 'keuangan.daftarSaran.index',
            'umum' => 'fasilitas.daftarSaran.index',
        ];

        $redirectRoute = $routeMap[$staffType] ?? 'fasilitas.daftarSaran.index';

        return redirect()->route($redirectRoute)->with('success', 'Status saran berhasil diperbarui.');
    }
}

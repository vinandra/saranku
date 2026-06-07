<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Departemen;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KelolaPegawaiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $pegawai = Pegawai::query()
            ->with(['user', 'departemen'])
            ->when($search, function ($query) use ($search) {
                $query->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('nama', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        $departemen = Departemen::query()->orderBy('id')->get();

        return view('pages.admin.manajemenPegawai.index', compact('pegawai', 'search', 'departemen'));
    }

    public function update(Request $request, Pegawai $pegawai)
    {
        $request->validate([
            'departemen_id' => ['nullable', Rule::exists('departemen', 'id')],
        ]);

        $departemenId = $request->input('departemen_id') ?: null;

        $pegawai->departemen_id = $departemenId;
        $pegawai->jenis_pegawai = $departemenId ? 'staff' : 'dosen';
        $pegawai->save();

        return redirect()
            ->route('admin.manajemenPegawai.index', $request->only('search', 'page'))
            ->with('success', 'Akun pegawai berhasil diperbarui.');
    }
}

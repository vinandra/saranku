<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use Illuminate\Http\Request;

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

        return view('pages.admin.manajemenPegawai.index', compact('pegawai', 'search'));
    }
}

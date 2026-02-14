<?php

namespace App\Http\Controllers\Admin;

use App\Models\Saran;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DaftarSaranController extends Controller
{
    public function index()
    {
        $saran = Saran::query()
            ->with(['user', 'departemen', 'klasifikasiTerbaru'])
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('pages.admin.daftarSaran.index', compact('saran'));
    }

    public function update(Request $request, Saran $daftarSaran)
    {
        $request->validate([
            'status' => ['required', Rule::in(['new', 'processing', 'completed'])],
        ]);

        $daftarSaran->status = $request->input('status');
        $daftarSaran->save();

        return redirect()
            ->route('admin.daftarSaran.index')
            ->with('success', 'Status saran berhasil diperbarui.');
    }
}

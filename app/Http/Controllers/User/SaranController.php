<?php

namespace App\Http\Controllers\User;

use App\Models\Saran;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class SaranController extends Controller
{
    public function index()
    {
        $saran = Saran::where('user_id', Auth::user()->id)->paginate(10);

        return view('pages.user.saran.index', compact(
            'saran',
        ));
    }

    public function create()
    {
        return view('pages.user.saran.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'saran' => 'required|string|max:5000',
            'photo' => 'nullable|image|max:2048',
        ]);

        $mlApiUrl = rtrim(config('services.ml.base_url'), '/') . '/predict';
        
        $payload = [
            'id' => Auth::id(),
            'saran' => $validated['saran'],
        ];

        try {
            $response = Http::timeout(10)->post($mlApiUrl, $payload);
        } catch (\Throwable $th) {
            return back()
                ->withInput()
                ->withErrors(['saran' => 'Gagal terhubung ke layanan analisis. Pastikan service Python berjalan.']);
        }

        if (!$response->successful()) {
            return back()
                ->withInput()
                ->withErrors(['saran' => 'Layanan analisis tidak merespons dengan benar.']);
        }

        $data = $response->json();

        $sentimen = strtolower($data['sentimen'] ?? 'netral');
        $allowedSentimen = ['positif', 'negatif', 'netral'];
        if (!in_array($sentimen, $allowedSentimen, true)) {
            $sentimen = 'netral';
        }

        $svmScore = isset($data['SVMKlasifikasiScore']) && is_numeric($data['SVMKlasifikasiScore'])
            ? (float) $data['SVMKlasifikasiScore']
            : null;

        $existingRecent = Saran::where('user_id', Auth::id())
            ->where('content', $validated['saran'])
            ->where('created_at', '>=', now()->subMinutes(2))
            ->latest()
            ->first();

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('saran-photos', 'public');
        }

        $payloadToSave = [
            'label' => $data['Label'] ?? '-',
            'svm_score' => $svmScore,
            'departemen' => $data['departemen'] ?? '-',
            'sentimen' => $sentimen,
            'sub_label' => $data['subLabel'] ?? null,
            'subsub_label' => $data['subSubLabel'] ?? null,
            'api_id' => $data['id'] ?? null,
            'photo_proof' => $photoPath,
        ];

        $saran = $existingRecent
            ? tap($existingRecent)->update($payloadToSave)
            : Saran::create(array_merge([
                'user_id' => Auth::id(),
                'content' => $validated['saran'],
            ], $payloadToSave));

        return redirect()
            ->route(auth()->user()->role . '.saran.index')
            ->with('success', 'Saran berhasil diproses dan disimpan.');
    }
    
    public function show($id)
    {
        $saran = Saran::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('pages.user.saran.show', compact('saran'));
    }

    public function edit($id)
    {
        $saran = Saran::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('pages.user.saran.edit', compact('saran'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'saran' => 'required|string|max:5000',
            'photo' => 'nullable|image|max:2048',
        ]);

        $mlApiUrl = rtrim(config('services.ml.base_url'), '/') . '/predict';

        $saran = Saran::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $payload = [
            'id' => Auth::id(),
            'saran' => $validated['saran'],
        ];

        try {
            $response = Http::timeout(10)->post($mlApiUrl, $payload);
        } catch (\Throwable $th) {
            return back()
                ->withInput()
                ->withErrors(['saran' => 'Gagal terhubung ke layanan analisis. Pastikan service Python berjalan.']);
        }

        if (!$response->successful()) {
            return back()
                ->withInput()
                ->withErrors(['saran' => 'Layanan analisis tidak merespons dengan benar.']);
        }

        $data = $response->json();

        $sentimen = strtolower($data['sentimen'] ?? 'netral');
        $allowedSentimen = ['positif', 'negatif', 'netral'];
        if (!in_array($sentimen, $allowedSentimen, true)) {
            $sentimen = 'netral';
        }

        $svmScore = isset($data['SVMKlasifikasiScore']) && is_numeric($data['SVMKlasifikasiScore'])
            ? (float) $data['SVMKlasifikasiScore']
            : null;

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('saran-photos', 'public');
        }

        $payloadToSave = [
            'label' => $data['Label'] ?? '-',
            'svm_score' => $svmScore,
            'departemen' => $data['departemen'] ?? '-',
            'sentimen' => $sentimen,
            'sub_label' => $data['subLabel'] ?? null,
            'subsub_label' => $data['subSubLabel'] ?? null,
            'api_id' => $data['id'] ?? null,
        ];
        if ($photoPath) {
            $payloadToSave['photo_proof'] = $photoPath;
        }

        $saran->update(array_merge([
            'user_id' => Auth::id(),
            'content' => $validated['saran'],
        ], $payloadToSave));

        return redirect()->route(auth()->user()->role.'.saran.index')
            ->with('success', 'Saran berhasil diubah dan disimpan.');
    }

    public function destroy($id)
    {
        $saran = Saran::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();
        $saran->delete();
        return redirect()
            ->route(auth()->user()->role . '.saran.index')
            ->with('success', 'Saran berhasil dihapus.');
    }
}

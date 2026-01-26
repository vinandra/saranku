<?php

namespace App\Http\Controllers\User;

use App\Models\Saran;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class HomeController extends Controller
{
    public function index()
    {
        return view('pages.home');
    }

    public function storeGuest(Request $request)
    {
        $validated = $request->validate([
            'saran' => 'required|string|max:5000',
            'photo' => 'nullable|image|max:2048',
        ]);

        $mlApiUrl = rtrim(config('services.ml.base_url', env('ML_API_URL', 'http://127.0.0.1:5001')), '/') . '/predict';

        $payload = [
            'id' => null,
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

        $existingRecent = Saran::whereNull('user_id')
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
            'api_id' => null,
            'photo_proof' => $photoPath,
        ];

        $existingRecent
            ? tap($existingRecent)->update($payloadToSave)
            : Saran::create(array_merge([
                'user_id' => null,
                'content' => $validated['saran'],
            ], $payloadToSave));

        return back()->with('success', 'Saran berhasil dikirim sebagai anonim.');
    }
}

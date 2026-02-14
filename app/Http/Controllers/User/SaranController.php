<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Departemen;
use App\Models\Klasifikasi;
use App\Models\Saran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class SaranController extends Controller
{
    public function index()
    {
        $saran = Saran::with(['departemen', 'klasifikasiTerbaru'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('pages.user.saran.index', compact('saran'));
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

        // Panggil API analisis (jika tersedia)
        $analysis = $this->analyzeSaran($validated['saran']);

        // Default nilai jika analisis gagal / API tidak tersedia
        $labelRaw = null;
        $departemenId = null;
        $svmScore = null;
        $sentimen = null;

        if ($analysis !== null) {
            // Normalisasi data dari API
            $labelRaw = $this->extractLabelFromApi($analysis);
            $departemenId = $this->mapLabelToDepartemenId($labelRaw);
            $svmScore = $this->extractScoreFromApi($analysis);

            $sentimenRaw = strtolower($analysis['sentimen'] ?? '');
            $sentimen = in_array($sentimenRaw, ['positif', 'negatif'], true) ? $sentimenRaw : null;
        } else {
            // Beri tahu user bahwa analisis otomatis gagal tapi saran tetap disimpan
            session()->flash('warning', 'Saran disimpan tanpa analisis otomatis karena layanan analisis tidak tersedia.');
        }

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('saran-photos', 'public');
        }

        // Simpan saran utama
        $saran = Saran::create([
            'user_id' => Auth::id(),
            'departemen_id' => $departemenId,
            'content' => $validated['saran'],
            'status' => 'new',
            'photo_proof' => $photoPath,
        ]);

        // Simpan hasil klasifikasi (riwayat per model) jika analisis tersedia
        if ($analysis !== null) {
            Klasifikasi::create([
                'saran_id' => $saran->id,
                'model' => 'svm',
                'label' => $labelRaw ?? '-',
                'sub_label' => $analysis['subLabel'] ?? null,
                'subsub_label' => $analysis['subSubLabel'] ?? null,
                'model_score' => $svmScore,
                'sentimen' => $sentimen,
            ]);
        }

        return redirect()
            ->route('user.saran.index')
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

        $saran = Saran::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Panggil API analisis (jika tersedia)
        $analysis = $this->analyzeSaran($validated['saran']);

        // Default nilai jika analisis gagal / API tidak tersedia
        $labelRaw = null;
        $departemenId = null;
        $svmScore = null;
        $sentimen = null;

        if ($analysis !== null) {
            $labelRaw = $this->extractLabelFromApi($analysis);
            $departemenId = $this->mapLabelToDepartemenId($labelRaw);
            $svmScore = $this->extractScoreFromApi($analysis);

            $sentimenRaw = strtolower($analysis['sentimen'] ?? '');
            $sentimen = in_array($sentimenRaw, ['positif', 'negatif'], true) ? $sentimenRaw : null;
        } else {
            session()->flash('warning', 'Saran diubah tanpa analisis otomatis karena layanan analisis tidak tersedia.');
        }

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('saran-photos', 'public');
        }

        // Update data utama saran
        $updateData = [
            'content' => $validated['saran'],
            'departemen_id' => $departemenId,
        ];
        if ($photoPath) {
            $updateData['photo_proof'] = $photoPath;
        }
        $saran->update($updateData);

        // Tambah entri klasifikasi baru (riwayat) jika analisis tersedia
        if ($analysis !== null) {
            Klasifikasi::create([
                'saran_id' => $saran->id,
                'model' => 'svm',
                'label' => $labelRaw ?? '-',
                'sub_label' => $analysis['subLabel'] ?? null,
                'subsub_label' => $analysis['subSubLabel'] ?? null,
                'model_score' => $svmScore,
                'sentimen' => $sentimen,
            ]);
        }

        return redirect()
            ->route('user.saran.index')
            ->with('success', 'Saran berhasil diubah dan disimpan.');
    }

    public function destroy($id)
    {
        $saran = Saran::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();
        $saran->delete();
        return redirect()
            ->route('user.saran.index')
            ->with('success', 'Saran berhasil dihapus.');
    }

    /**
     * Panggil layanan analisis SVM.
     * Mengembalikan array hasil analisis atau null jika layanan tidak tersedia / error.
     */
    private function analyzeSaran(string $text): ?array
    {
        $baseUrl = trim((string) config('services.ml.base_url'));
        if ($baseUrl === '') {
            return null;
        }

        $mlApiUrl = rtrim($baseUrl, '/') . '/predict';

        try {
            $response = Http::timeout(10)->post($mlApiUrl, [
                'saran' => $text,
            ]);
        } catch (\Throwable $th) {
            return null;
        }

        if (!$response->successful()) {
            return null;
        }

        return $response->json();
    }

    /**
     * Ambil label dari response API (mendukung beberapa format key).
     */
    private function extractLabelFromApi(array $data): ?string
    {
        // Dukungan untuk "Label" (camel-case) dan "label" (lowercase)
        return $data['Label'] ?? $data['label'] ?? null;
    }

    /**
     * Ambil skor model dari response API (mendukung beberapa format key).
     */
    private function extractScoreFromApi(array $data): ?float
    {
        if (isset($data['SVMKlasifikasiScore']) && is_numeric($data['SVMKlasifikasiScore'])) {
            return (float) $data['SVMKlasifikasiScore'];
        }

        if (isset($data['modelScore']) && is_numeric($data['modelScore'])) {
            return (float) $data['modelScore'];
        }

        return null;
    }

    /**
     * Mapping label hasil klasifikasi ke ID departemen.
     *
     * Sarana Prasarana = 1 (Fasilitas)
     * Pendidikan = 2 (Akademik)
     * Manajemen (Tata Pamong, Tata Kelola, Kepemimpinan) = 3 (TU)
     * Kemahasiswaan = 4 (Kemahasiswaan)
     * Keuangan = 5 (Keuangan)
     */
    private function mapLabelToDepartemenId(?string $label): ?int
    {
        if (!$label) {
            return null;
        }

        $normalized = strtolower(trim($label));

        $map = [
            'sarana prasarana' => 1,
            'pendidikan' => 2,
            'manajemen (tata pamong, tata kelola, kepemimpinan)' => 3,
            'kemahasiswaan' => 4,
            'keuangan' => 5,
        ];

        return $map[$normalized] ?? null;
    }
}

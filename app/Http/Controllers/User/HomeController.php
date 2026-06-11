<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Klasifikasi;
use App\Models\Role;
use App\Models\Saran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class HomeController extends Controller
{
    /** ID user anonim dari UserSeeder */
    private const ANONYMOUS_USER_ID = 12;

    public function index()
    {
        if (Auth::check()) {
            return back();
        }
        
        return view('pages.home', [
            'isLoggedIn' => Auth::check(),
        ]);
    }

    public function storeGuest(Request $request)
    {
        $validated = $request->validate([
            'saran' => 'required|string|max:5000',
            'photo' => 'nullable|image|max:2048',
        ]);

        $this->saveSaran($validated['saran'], self::ANONYMOUS_USER_ID, $request);

        return back()->with('success', 'Saran berhasil dikirim sebagai anonim.');
    }

    public function storeWithLogin(Request $request)
    {
        $validated = $request->validate([
            'saran' => 'required|string|max:5000',
            'photo' => 'nullable|image|max:2048',
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100'],
            'tipe' => ['required', 'in:mahasiswa,pegawai'],
        ], [
            'nama.required' => 'Nama tidak boleh kosong',
            'email.required' => 'Email tidak boleh kosong',
            'email.email' => 'Format email tidak valid',
            'tipe.required' => 'Pilih tipe akun (Mahasiswa atau Pegawai)',
            'tipe.in' => 'Tipe akun tidak valid',
        ]);

        $nama = trim($validated['nama']);
        $email = strtolower(trim($validated['email']));

        $userQuery = User::query()
            ->whereRaw('LOWER(nama) = ?', [mb_strtolower($nama)])
            ->where(function ($builder) use ($email) {
                $builder->whereRaw('LOWER(email) = ?', [$email])
                    ->orWhereRaw('LOWER(email2) = ?', [$email]);
            });

        if ($validated['tipe'] === 'mahasiswa') {
            $userQuery->whereHas('mahasiswa');
        } else {
            $userQuery->whereHas('pegawai');
        }

        $user = $userQuery->first();

        if (! $user) {
            return back()
                ->withInput($request->only('saran'))
                ->withErrors(['login' => 'Nama, email, atau tipe akun tidak sesuai.']);
        }

        Auth::login($user);
        $request->session()->regenerate();

        $this->saveSaran($validated['saran'], $user->id, $request);

        if ($user->role_id === Role::ROLE_ADMIN) {
            return redirect()->route('admin.dashboard')
                ->with('success', 'Saran berhasil dikirim.');
        }

        if ($user->role_id === Role::ROLE_STAFF) {
            return redirect()->route('staff.dashboard')
                ->with('success', 'Saran berhasil dikirim.');
        }

        return redirect()->route('user.saran.index')
            ->with('success', 'Saran berhasil diproses dan disimpan.');
    }

    private function saveSaran(string $content, int $userId, Request $request): Saran
    {
        $analysis = $this->analyzeSaran($content);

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
        }

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('saran-photos', 'public');
        }

        $saran = Saran::create([
            'user_id' => $userId,
            'departemen_id' => $departemenId,
            'content' => $content,
            'status' => 'new',
            'photo_proof' => $photoPath,
        ]);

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

        return $saran;
    }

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

        if (! $response->successful()) {
            return null;
        }

        return $response->json();
    }

    private function extractLabelFromApi(array $data): ?string
    {
        return $data['Label'] ?? $data['label'] ?? null;
    }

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

    private function mapLabelToDepartemenId(?string $label): ?int
    {
        if (! $label) {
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

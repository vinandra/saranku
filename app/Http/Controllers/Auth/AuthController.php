<?php

namespace App\Http\Controllers\Auth;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use function Flasher\Prime\flash;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return back();
        }
        return view('auth.login');
    }

    public function suggestNames(Request $request)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'tipe' => ['required', 'in:mahasiswa,pegawai'],
        ]);

        $query = trim($validated['q'] ?? '');
        if (mb_strlen($query) < 2) {
            return response()->json([]);
        }

        $users = User::query()
            ->select('nama')
            ->when($validated['tipe'] === 'mahasiswa', fn ($builder) => $builder->whereHas('mahasiswa'))
            ->when($validated['tipe'] === 'pegawai', fn ($builder) => $builder->whereHas('pegawai'))
            ->where('nama', 'like', '%'.$query.'%')
            ->orderBy('nama')
            ->limit(10)
            ->pluck('nama')
            ->unique()
            ->values();

        return response()->json($users);
    }

    public function login(Request $request)
    {
        if (Auth::check()) {
            return back();
        }

        $validated = $request->validate([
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
            flash()->error('Nama, email, atau tipe akun tidak sesuai.');
            return back()->withInput($request->only('nama', 'email', 'tipe'));
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        if ($user->role_id === Role::ROLE_ADMIN) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role_id === Role::ROLE_STAFF) {
            return redirect()->route('staff.dashboard');
        }

        if ($user->role_id === Role::ROLE_USER) {
            return redirect()->route('user.dashboard');
        }

        abort(403, 'Unauthorized');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return back();
        }

        return view('auth.register');
    }

    public function showRegisterStaff()
    {
        if (Auth::check()) {
            return back();
        }

        return view('auth.multiRegis.register-staff');
    }

    public function registerStaff(Request $request)
    {
        if (Auth::check()) {
            return back();
        }

        try {
            $validated = $request->validate([
                'nama' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255', 'unique:users,email'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
                'jenis_kelamin' => ['required', 'in:L,P'],
                'tanggal_lahir' => ['required', 'date'],
                'nip' => ['required', 'string', 'max:30', 'unique:pegawai,nip'],
                'jenis_pegawai' => ['required', 'in:staff,dosen'],
            ]);
        } catch (ValidationException $e) {
            flash()->error('Periksa kembali data pendaftaran staff.');
            throw $e;
        }

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'role_id' => Role::ROLE_USER,
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
            ]);

            $user->pegawai()->create([
                'departemen_id' => null,
                'nip' => $validated['nip'],
                'jenis_pegawai' => $validated['jenis_pegawai'],
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        flash()->success('Registrasi staff berhasil. Selamat datang!');
        return redirect()->route('user.dashboard');
    }

    public function showRegisterWali()
    {
        if (Auth::check()) {
            return back();
        }

        return view('auth.multiRegis.register-wali');
    }

    public function showRegisterTamu()
    {
        if (Auth::check()) {
            return back();
        }

        return view('auth.multiRegis.register-tamu');
    }

    public function registerTamu(Request $request)
    {
        if (Auth::check()) {
            return back();
        }

        try {
            $validated = $request->validate([
                'nama' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255', 'unique:users,email'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
                'jenis_kelamin' => ['required', 'in:L,P'],
                'tanggal_lahir' => ['required', 'date'],
            ]);
        } catch (ValidationException $e) {
            flash()->error('Periksa kembali data pendaftaran tamu.');
            throw $e;
        }

        $user = User::create([
            'role_id' => Role::ROLE_USER,
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        flash()->success('Registrasi tamu berhasil. Selamat datang!');
        return redirect()->route('user.dashboard');
    }

    public function register(Request $request){
        if (Auth::check()) {
            return back();
        }

        try {
            $validated = $request->validate([
                'nama' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255', 'unique:users,email'],
                'nim' => ['required', 'string', 'max:20', 'unique:mahasiswa,nim'],
                'fakultas' => ['required', 'string', 'max:10'],
                'prodi' => ['required', 'string', 'max:100'],
                'status_mahasiswa' => ['required', 'in:aktif,cuti,lulus,dropout'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
                'jenis_kelamin' => ['required', 'in:L,P'],
                'tanggal_lahir' => ['required', 'date'],
            ]);
        } catch (ValidationException $e) {
            flash()->error('Periksa kembali data pendaftaran.');
            throw $e;
        }

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'role_id' => Role::ROLE_USER,
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
            ]);

            $user->mahasiswa()->create([
                'nim' => $validated['nim'],
                'fakultas' => $validated['fakultas'],
                'prodi' => $validated['prodi'],
                'status_mahasiswa' => $validated['status_mahasiswa'],
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        flash()->success('Registrasi berhasil. Selamat datang!');
        return redirect()->route('user.dashboard');
    }

    public function logout(){
        if(!Auth::check()) {
            return redirect('login');
        }

        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login');
    }
}

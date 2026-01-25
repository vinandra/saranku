<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

use function Flasher\Prime\flash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        if (Auth::check()) {
            return back();
        }

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email tidak boleh kosong',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password tidak boleh kosong',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            if ($user->role === 'dosen') {
                return redirect()->route('dashboard');
            }

            if ($user->role === 'guest') {
                return redirect()->route('guest.dashboard');
            }

            if ($user->role === 'orangtua') {
                return redirect()->route('orangtua.dashboard');
            }

            if ($user->role === 'staff') {
                $staffType = optional($user->staff)->jenis_staff;

                $staffRoutes = [
                    'staff_fasilitas' => 'staff.fasilitas.dashboard',
                    'staff_akademik' => 'staff.akademik.dashboard',
                    'staff_tu' => 'staff.tu.dashboard',
                    'staff_kemahasiswaan' => 'staff.kemahasiswaan.dashboard',
                    'staff_keuangan' => 'staff.keuangan.dashboard',
                    'staff_umum' => 'staff.umum.dashboard',
                ];

                if ($staffType && array_key_exists($staffType, $staffRoutes)) {
                    return redirect()->route($staffRoutes[$staffType]);
                }

                abort(403, 'Unauthorized');
            }

            return redirect()->route('mahasiswa.dashboard');
        }
        flash()->error('Email atau Password Salah !');
        return back()->withInput($request->only('email'));
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('mahasiswa.dashboard');
        }

        return view('auth.register');
    }

    public function register(Request $request){
        if (Auth::check()) {
            return back();
        }

        try {
            $validated = $request->validate([
                'nama' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255', 'unique:users,email'],
                'nim' => ['required', 'string', 'max:20', 'unique:mahasiswas,nim'],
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
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
                'role' => 'mahasiswa',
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
        return redirect()->route('mahasiswa.dashboard');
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

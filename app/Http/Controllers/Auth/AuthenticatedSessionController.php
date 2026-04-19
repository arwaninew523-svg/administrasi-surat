<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;
use App\Models\SuratKeluar;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
        */
//     public function index()
// {
//     $testKeputusan = SuratKeluar::where('kategori', 'like', 'A.1%')->count();
    
//     // Ini akan menghentikan aplikasi dan menampilkan angka di layar
//     dd($testKeputusan);

//     return Inertia::render('Dashboard', [
//         'stats' => [
//             'keputusan' => $testKeputusan,
//             // Hitung semua yang sudah disetujui (Pastikan 'status' di DB isinya apa)
//             'total_arsip' => SuratKeluar::where('status', 'approved')->count(),
            
//             // Mencari yang mengandung kode kategori di awal
//             'keputusan'   => SuratKeluar::where('kategori', 'like', 'A.1%')->count(),
//             'internal'    => SuratKeluar::where('kategori', 'like', 'A.2%')->count(),
//             'universitas' => SuratKeluar::where('kategori', 'like', 'A.3%')->count(),
//             'mahad'       => SuratKeluar::where('kategori', 'like', 'A.4%')->count(),
//             'ext_mahad'   => SuratKeluar::where('kategori', 'like', 'A.5%')->count(),
//             'rutin'       => SuratKeluar::where('kategori', 'like', 'A.6%')->count(),
//             'non_rutin'   => SuratKeluar::where('kategori', 'like', 'A.7%')->count(),
//             'fotocopy'    => SuratKeluar::where('kategori', 'like', 'A.8%')->count(),
//             'rental'      => SuratKeluar::where('kategori', 'like', 'A.9%')->count(),
//             'khusus'      => SuratKeluar::where('kategori', 'like', 'A.10%')->count(),
//             'laporan'     => SuratKeluar::where('kategori', 'like', 'A.11%')->count(),
//         ]
//     ]);
// }
    
    public function index()
    {
        // Kita paksa kasih angka manual dulu buat ngetes jalur datanya
        $dataDummy = [
            'total_arsip' => 10,
            'keputusan'   => 5,
            'internal'    => 3
        ];

        return Inertia::render('Dashboard', [
            'stats' => $dataDummy
        ]);
    }


    public function create(): Response
    {
        return Inertia::render('Auth/Login', [
            'canResetPassword' => Route::has('password.request'),
            'status' => session('status'),
        ]);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}

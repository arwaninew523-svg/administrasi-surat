<?php
namespace App\Http\Controllers;

use App\Models\SuratKeluar;
use Inertia\Inertia;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
  public function index()
    {
        // Ambil data stats
        $stats = [
            'total_arsip' => SuratKeluar::where('status', 'approved')->count(),
            'keputusan'   => SuratKeluar::where('kategori', 'like', 'A.1%')->count(),
            'internal'    => SuratKeluar::where('kategori', 'like', 'A.2%')->count(),
            'universitas' => SuratKeluar::where('kategori', 'like', 'A.3%')->count(),
            'mahad'       => SuratKeluar::where('kategori', 'like', 'A.4%')->count(),
            'ext_mahad'   => SuratKeluar::where('kategori', 'like', 'A.5%')->count(),
            'rutin'       => SuratKeluar::where('kategori', 'like', 'A.6%')->count(),
            'non_rutin'   => SuratKeluar::where('kategori', 'like', 'A.7%')->count(),
            'fotocopy'    => SuratKeluar::where('kategori', 'like', 'A.8%')->count(),
            'rental'      => SuratKeluar::where('kategori', 'like', 'A.9%')->count(),
            'khusus'      => SuratKeluar::where('kategori', 'like', 'A.10%')->count(),
            'laporan'     => SuratKeluar::where('kategori', 'like', 'A.11%')->count(),
        ];

        return Inertia::render('Dashboard', [
            'stats' => $stats
        ]);
    }
}
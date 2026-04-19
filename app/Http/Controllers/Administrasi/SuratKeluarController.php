<?php

namespace App\Http\Controllers\Administrasi;

use App\Http\Controllers\Controller;
use App\Models\SuratKeluar;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
// use App\Models\Surat;  
use App\Mail\VerifikasiSuratMail;
use Illuminate\Support\Facades\Mail;

// use PDF;

class SuratKeluarController extends Controller
{
    public function index(Request $request) 
    { 
        // 1. Inisialisasi query dengan relasi
        $query = SuratKeluar::with('creator', 'approver');

        // 2. Logika Filter: Cek parameter 'search' dari URL
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('kategori', 'like', '%' . $searchTerm . '%')
                ->orWhere('namasurat', 'like', '%' . $searchTerm . '%');
            });
        }

        // 3. Eksekusi query (latest = urutkan dari yang terbaru)
        $surats = $query->latest()->get();

        // 4. Kirim ke Inertia (Hanya satu key 'surats'!)
        return Inertia::render('Administrasi/surat-keluar/Index', [
            'surats'  => $surats,
            'filters' => $request->only(['search']),
        ]);
    }

    public function create()
    {
        return Inertia::render('Administrasi/surat-keluar/Create');
    }

   public function store(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'kategori'       => 'required|string',
            'namasurat'      => 'required|string',
            'tujuan_nama'    => 'nullable|string',
            'tujuan_jabatan' => 'nullable|string',
            'tempat'         => 'required|string',
            'lampiran'       => 'nullable|string',
            'isi_paragraf'   => 'required|array',
        ]);

        // 2. Logika Penomoran Otomatis (Pure PHP)
        // Ambil ID terakhir untuk menentukan nomor urut selanjutnya
        $lastSurat = SuratKeluar::latest('id')->first();
        $nextId = $lastSurat ? ($lastSurat->id + 1) : 1;
        
        // Format ID jadi 2 digit (01, 02, dst)
        $idPad = str_pad($nextId, 2, '0', STR_PAD_LEFT);
        
        // Ambil inisial kategori (misal: "A.1-Keputusan" jadi "A.1")
        $kategoriSingkat = explode('-', $request->kategori)[0];
        
        $bulanRomawi = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
        ];
        $bulan = $bulanRomawi[date('n')];
        $tahun = date('Y');

        // Gabungkan jadi nomor surat utuh
        // Format: 0828/URUT/KATEGORI/18.05.97/071.095/BULAN/TAHUN
        $nomorBaru = "0828/{$idPad}/{$kategoriSingkat}/18.05.97/071.095/{$bulan}/{$tahun}";

        // 3. Simpan ke Database (Cukup 1x Create)
        SuratKeluar::create([
            'nomor_surat'    => $nomorBaru, // Masukkan nomor yang sudah dibuat
            'kategori'       => $request->kategori,
            'namasurat'      => $request->namasurat,
            'tujuan_nama'    => $request->tujuan_nama,
            'tujuan_jabatan' => $request->tujuan_jabatan,
            'tempat'         => $request->tempat,
            'lampiran'       => $request->lampiran,
            'isi_paragraf'   => $request->isi_paragraf, 
            'created_by'     => Auth::id(),
            'status'         => 'pending',
        ]);

        return redirect('/administrasi/surat-keluar')
            ->with('success', 'Alhamdulillah, surat berhasil dibuat dengan nomor ' . $nomorBaru);
    }

    public function show($id) // Gunakan ID saja
{
    // Ambil fresh dari database
    $surat = \App\Models\SuratKeluar::with(['creator', 'approver'])->findOrFail($id);
    
    return Inertia::render('Administrasi/surat-keluar/Show', [
        'surat' => $surat
    ]);
}

    public function edit($id)
    {
        // Cari manual karena tidak pakai route model binding di URL terkadang lebih aman tanpa Ziggy
        $surat = SuratKeluar::findOrFail($id);

        return Inertia::render('Administrasi/surat-keluar/Edit', [
            'surat' => $surat
        ]);
    }

    public function update(Request $request, $id)
    {
        $surat = SuratKeluar::findOrFail($id);

        $request->validate([
            'kategori'       => 'required|string',
            'namasurat'      => 'required|string',
            'tujuan_nama'    => 'nullable|string',
            'tujuan_jabatan' => 'nullable|string',
            'tempat'         => 'required|string',
            'lampiran'       => 'nullable|string',
            'isi_paragraf'   => 'required|array',
        ]);

        $surat->update([
            'kategori'       => $request->kategori,
            'namasurat'      => $request->namasurat,
            'tujuan_nama'    => $request->tujuan_nama,
            'tujuan_jabatan' => $request->tujuan_jabatan,
            'tempat'         => $request->tempat,
            'lampiran'       => $request->lampiran,
            'isi_paragraf'   => $request->isi_paragraf,
        ]);

        return redirect('/administrasi/surat-keluar')
            ->with('success', 'Surat berhasil diperbarui');
    }

    public function destroy($id)
    {
        $surat = SuratKeluar::findOrFail($id);
        $surat->delete();

        return redirect('/administrasi/surat-keluar')
            ->with('success', 'Surat berhasil dihapus');
    }

  public function print($id)
    {
        $surat = SuratKeluar::findOrFail($id);

        // Pastikan 'pdf.surat' merujuk ke resources/views/pdf/print.blade.php
        $pdf = Pdf::loadView('pdf.print', compact('surat'))
                ->setOption(['isRemoteEnabled' => true]);

        return $pdf->stream('Surat-Keluar-' . $surat->id . '.pdf');
    }

    public function arsip()
    {
        // Mengambil jumlah surat per kategori yang sudah di-approve
        $stats = [
            'keputusan' => SuratKeluar::where('kategori', 'like', 'Permohonan%')->where('status', 'Approved')->count(),
            'keterangan' => SuratKeluar::where('kategori', 'like', 'Keterangan%')->where('status', 'approved')->count(),
            'undangan' => SuratKeluar::where('kategori', 'like', 'Undangan%')->where('status', 'approved')->count(),
            'tugas' => SuratKeluar::where('kategori', 'like', 'Tugas%')->where('status', 'approved')->count(),
        ];

        return Inertia::render('Administrasi/surat-keluar/Arsip', [
            'stats' => $stats
        ]);
    }


    public function approve($id)
    {
        $surat = SuratKeluar::findOrFail($id);
        $surat->update([
            'status'      => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Surat berhasil disetujui');
    }
    public function showVerifikasi($id)
    {
        $surat = SuratKeluar::findOrFail($id);
        
        // Kirim data ke Vue
        return inertia('Administrasi/Public/VerifikasiSurat', [
            // resources\js\Pages\Administrasi\Public\VerifikasiSurat.vue
            'surat' => $surat
        ]);
    }

    public function verifikasiProses(Request $request, $id)
    {
        $surat = SuratKeluar::findOrFail($id);
        
        // Saya sarankan update statusnya juga biar sinkron dengan dashboard
        $surat->update([
            'status'     => 'approved', // Sesuaikan dengan nama kolommu
            'verifikasi' => 'approved',
            'updated_at' => now()
        ]);

        // Menggunakan redirect ke route yang spesifik lebih aman di Inertia
        return redirect('/verifikasisurat' . $id)
            ->with('success', 'Alhamdulillah, surat berhasil diverifikasi secara elektronik.');
    }

    public function viewDigital($id)
    {
        $surat = SuratKeluar::findOrFail($id);
        
        // Pastikan file PDF ada di folder storage/public/surat_keluar
        $pdfUrl = asset('storage/surat_keluar/' . $surat->isi); 

        return inertia('Public/DocumentViewer', [
            'surat' => $surat,
            'pdfUrl' => $pdfUrl,
            'qrCodeUrl' => "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . url("/document/check/$id")
        ]);
    }

    public function kirimEmail($id)
    {
        $surat = SuratKeluar::findOrFail($id);

        try {
            // Untuk testing, kita kirim ke email simulasi
            // Link verifikasi akan mengarah ke domain APP_URL kamu
            Mail::to('ali.ridla@ibrahimy.ac.id')->send(new VerifikasiSuratMail($surat));

            return back()->with('success', 'Simulasi: Email verifikasi berhasil dikirim ke Mailtrap!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal kirim email: ' . $e->getMessage());
        }
    }
}

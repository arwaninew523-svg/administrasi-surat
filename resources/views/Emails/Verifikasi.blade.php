<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Inter', Helvetica, Arial, sans-serif; line-height: 1.6; color: #334155; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e2e8f0; border-radius: 12px; }
        .header { text-align: center; margin-bottom: 30px; }
        .btn { display: inline-block; padding: 12px 24px; background-color: #4f46e5; color: #ffffff !important; text-decoration: none; border-radius: 8px; font-weight: bold; }
        .footer { margin-top: 30px; font-size: 12px; color: #94a3b8; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="galery/logo/logo perpus.png" alt="Logo" width="80">
            <h2>Verifikasi Surat Digital</h2>
        </div>
        <p>Yth. <strong>Bpk. Muhammad Ali Ridla, M.Kom</strong>,</p>
        <p>Mohon kesediaan Anda untuk melakukan verifikasi elektronik pada dokumen berikut:</p>
        
        <table style="width: 100%; background-color: #f8fafc; padding: 15px; border-radius: 8px;">
            <tr><td><strong>Nama Surat</strong></td><td>: {{ $surat->namasurat }}</td></tr>
            <tr><td><strong>Nomor Surat</strong></td><td>: {{ $surat->nomor_surat }}</td></tr>
            <tr><td><strong>Kategori</strong></td><td>: {{ $surat->kategori }}</td></tr>
        </table>

        <p style="text-align: center; margin-top: 30px;">
            <a href="{{ url('/verifikasisurat/' . $surat->id) }}" class="btn">Proses Verifikasi Sekarang</a>
        </p>

        <div class="footer">
            <p>Pesan ini dikirim otomatis oleh Sistem Administrasi Surat Perpustakaan Ibrahimy.</p>
        </div>
    </div>
</body>
</html>
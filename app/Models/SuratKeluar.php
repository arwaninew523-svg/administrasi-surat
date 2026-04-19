<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SuratKeluar extends Model
{
    use HasFactory;

    // 1. Tambahkan field baru ke fillable
    protected $fillable = [
        'nomor_surat',
        'kategori',       // Baru
        'namasurat',     // Baru (Ganti dari judul)
        'tujuan_nama',    // Baru
        'tujuan_jabatan', // Baru
        'tempat',         // Baru
        'lampiran',       // Baru
        'isi_paragraf',   // Baru (JSON/Array)
        'file',
        'status',
        'created_by',
        'approved_by',
        'approved_at',
    ];

    // 2. WAJIB: Cast isi_paragraf agar otomatis handle JSON <=> Array
    protected $casts = [
        'isi_paragraf' => 'array',
        'approved_at'  => 'datetime',
    ];

    public static function booted()
    {
        static::creating(function ($surat) {
            // Logika nomor surat tetap dipertahankan
            if (empty($surat->nomor_surat)) {
                $count = self::whereYear('created_at', now()->year)->count() + 1;
                $surat->nomor_surat = sprintf('%03d/SK/I/%d', $count, now()->year);
            }
        });
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
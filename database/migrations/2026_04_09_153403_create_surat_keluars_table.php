<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('surat_keluars', function (Blueprint $table) {
            $table->id();
            // Nomor surat otomatis (diatur di Model booted)
            $table->string('nomor_surat')->unique();

            // Identitas Surat Baru
            $table->string('kategori');
            $table->string('namasurat'); // Pengganti 'judul'
            $table->string('tujuan_nama')->nullable();
            $table->string('tujuan_jabatan')->nullable();
            $table->string('tempat');
            $table->string('lampiran')->nullable();

            // Isi surat menggunakan JSON agar fleksibel (array of paragraphs)
            $table->json('isi_paragraf')->nullable();
            
            // File dokumen (PDF)
            $table->string('file')->nullable();

            // Status workflow
            $table->enum('status', ['draft', 'pending', 'approved', 'rejected'])
                  ->default('draft');

            // Relasi user
            $table->foreignId('created_by')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->foreignId('approved_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_keluars');
    }
};
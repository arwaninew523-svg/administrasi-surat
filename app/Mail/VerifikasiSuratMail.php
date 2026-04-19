<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;

class VerifikasiSuratMail extends Mailable
{
    use Queueable, SerializesModels;

    public $surat;

    public function __construct($surat)
    {
        $this->surat = $surat;
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.verifikasi', // File blade yang dibuat di tahap 5
        );
    }
    
    public function envelope(): \Illuminate\Mail\Mailables\Envelope
    {
        return new \Illuminate\Mail\Mailables\Envelope(
            subject: 'Permohonan Verifikasi Surat: ' . $this->surat->namasurat,
        );
    }
}
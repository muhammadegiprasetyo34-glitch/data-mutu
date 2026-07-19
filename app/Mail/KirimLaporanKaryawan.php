<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class KirimLaporanKaryawan extends Mailable
{
    use Queueable, SerializesModels;

    public $karyawan;
    public $pesanTeks;

    /**
     * Create a new message instance.
     */
    public function __construct($karyawan, $pesanTeks)
    {
        $this->karyawan = $karyawan;
        $this->pesanTeks = $pesanTeks;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Laporan Hasil Evaluasi Kinerja Karyawan',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            htmlString: nl2br(e($this->pesanTeks)),
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}

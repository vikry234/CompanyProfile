<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PesanBaru extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Ada Pesanan Baru dari ' . ($this->data['nama'] ?? 'Pelanggan'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.pesanan',
        );
    }

    // Tambahkan juga di method build untuk cadangan (karena error build tadi)
    public function build()
    {
        return $this->view('emails.pesanan');
    }

    public function attachments(): array
    {
        return [];
    }
}

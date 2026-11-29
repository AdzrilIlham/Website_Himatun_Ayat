<?php

namespace App\Mail;

use App\Models\Donasi;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DonasiDiterimaMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public Donasi $donasi)
    {
        $this->donasi->loadMissing('kampanye');
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $kode = $this->resolveKodeDonasi();

        return new Envelope(
            subject: "Konfirmasi Donasi #{$kode} — Yayasan Himatun Ayat Bandung",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.donasi-diterima',
            text: 'emails.donasi-diterima-text',
            with: [
                'donasi' => $this->donasi,
                'kodeDonasi' => $this->resolveKodeDonasi(),
                'programDonasi' => $this->donasi->kampanye?->judul ?? 'Donasi Umum',
                'nominalFormatted' => 'Rp '.number_format((float) $this->donasi->nominal, 0, ',', '.'),
                'waktuTransaksi' => ($this->donasi->updated_at ?? now())
                    ->timezone('Asia/Jakarta')
                    ->translatedFormat('d F Y, H:i').' WIB',
                'whatsappAdmin' => (string) config('app.whatsapp_admin', '6283157371088'),
            ],
        );
    }

    /**
     * Resolve the donation code for display.
     */
    protected function resolveKodeDonasi(): string
    {
        return $this->donasi->kode_donasi ?: 'DNS-'.str_pad((string) $this->donasi->id, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}

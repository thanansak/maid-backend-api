<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\PaySlip;
use Barryvdh\DomPDF\Facade\Pdf;

class PaySlipMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public PaySlip $paySlip,
        public array $settings = [],
        public ?string $logoBase64 = null,
    ) {}

    public function envelope(): Envelope
    {
        $siteTitle = $this->settings['site_title'] ?? config('app.name');
        $period = $this->paySlip->period->translatedFormat('F Y');

        return new Envelope(
            subject: "{$siteTitle} — สลิปเงินเดือนงวด {$period}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.pay-slip',
            with: [
                'paySlip'    => $this->paySlip,
                'settings'   => $this->settings,
                'logoBase64' => $this->logoBase64,
                'siteTitle'  => $this->settings['site_title'] ?? config('app.name'),
            ],
        );
    }

    /**
     * แนบ PDF สลิปเงินเดือน
     */
    public function attachments(): array
    {
        $pdf = Pdf::loadView('pdf.pay-slip', [
            'paySlip'    => $this->paySlip,
            'settings'   => $this->settings,
            'logoBase64' => $this->logoBase64,
        ])->setPaper('a4');

        $fileName = "payslip_{$this->paySlip->employee->first_name}_{$this->paySlip->period->format('Y_m')}.pdf";

        return [
            \Illuminate\Mail\Mailables\Attachment::fromData(
                fn () => $pdf->output(),
                $fileName,
            )->withMime('application/pdf'),
        ];
    }
}

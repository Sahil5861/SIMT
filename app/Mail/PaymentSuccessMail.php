<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;


class PaymentSuccessMail extends Mailable
{
    public $pdfPath;
    public $application;

    public function __construct($pdfPath, $application)
    {
        $this->pdfPath = $pdfPath;
        $this->application = $application;
    }

    public function build()
    {
        return $this->subject('Payment Successful')
            ->view('emails.payment_success')
            ->with([
                'name'   => $this->application->username,
                'course' => $this->application->discipline,
                'amount' => $this->application->fees_amount,
                'app_id' => $this->application->id,
            ])
            ->attach($this->pdfPath, [
                'as' => 'Receipt_'.$this->application->receipt_no.'.pdf',
                'mime' => 'application/pdf',
            ]);
    }
}

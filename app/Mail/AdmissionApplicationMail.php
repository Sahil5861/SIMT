<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdmissionApplicationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $name;
    public $email;
    public $phone;

    /**
     * Create a new message instance.
     */
    public function __construct($name, $email, $phone)
    {
        $this->name = $name;
        $this->email = $email;
        $this->phone = $phone;
    }

    /**
     * Get the message envelope.
     */
    public function build()
    {
        return $this->subject('Registration Successful – SITASRM Institute of Management and Technology')
                    ->view('emails.admission-application');
    }
}

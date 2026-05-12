<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdmissionApplicationMailtoAdmin extends Mailable
{
    use Queueable, SerializesModels;

    public $name;
    public $email;
    public $phone;
    public $city;


    /**
     * Create a new message instance.
     */
    public function __construct($name,$email,$phone,$city)
    {
        $this->name = $name;
        $this->email = $email;
        $this->phone = $phone;
        $this->city = $city;
    }

    /**
     * Get the message envelope.
     */
    public function build()
    {
        return $this->subject('New Admission Enquiry Received – PGDM Programme')
                    ->view('emails.admission-application-admin');
    }
}

<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StudentAccepted extends Mailable
{
    use Queueable, SerializesModels;

    public $studentName;
    public $studentEmail;
    public $password;
    public $field;

    public function __construct($studentName, $studentEmail, $password, $field)
    {
        $this->studentName  = $studentName;
        $this->studentEmail = $studentEmail;
        $this->password     = $password;
        $this->field        = $field;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Welcome to MyBTS — Your Account is Ready!',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.student_accepted',
        );
    }
}
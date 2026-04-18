<?php

namespace App\Mail;

use App\Models\Hospital;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewSlotAvailableMail extends Mailable
{
    use Queueable, SerializesModels;

    public $hospital;
    public $date;

    public function __construct(Hospital $hospital, $date)
    {
        $this->hospital = $hospital;
        $this->date = $date;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'إشعار: توفر مواعيد في ' . $this->hospital->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.slots-available',
            text: 'emails.slots-available-text'
        );
    }
}

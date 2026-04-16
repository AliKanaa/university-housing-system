<?php

namespace App\Mail;

use App\Models\bookingrequst;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingRejectedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $bookingRequest;
    public $userName;
    public $rejectionReason;
    public $dashboardUrl;

    public function __construct(bookingrequst $bookingRequest)
    {
        $this->bookingRequest = $bookingRequest;
        $this->userName = $bookingRequest->user->name;
        $this->rejectionReason = $bookingRequest->note_admin;
        $this->dashboardUrl = route('dashboard');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'إشعار بخصوص طلب الحجز الخاص بك',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking-rejected',
        );
    }
}

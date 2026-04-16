<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Queue\SerializesModels;

class BookingAcceptedMail extends Mailable
{
    use Queueable, SerializesModels;

    // ✅ نحفظ البيانات البسيطة فقط (strings & numbers)
    public $userName;
    public $userEmail;
    public $buildingNumber;
    public $roomNumber;
    public $bedNumber;
    public $adminNote;
    public $dashboardUrl;

    /**
     * ✅ نستقبل البيانات مباشرة كـ parameters بسيطة
     */
    public function __construct($userName, $userEmail, $buildingNumber, $roomNumber, $bedNumber, $adminNote)
    {
        $this->userName = $userName;
        $this->userEmail = $userEmail;
        $this->buildingNumber = $buildingNumber;
        $this->roomNumber = $roomNumber;
        $this->bedNumber = $bedNumber;
        $this->adminNote = $adminNote;
        $this->dashboardUrl = route('dashboard');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🎉 مبروك! تم قبول طلب الحجز الخاص بك',
            from: new Address(
                config('mail.from.address'),
                config('mail.from.name')
            ),
            replyTo: [
                new Address(config('mail.from.address'), config('mail.from.name'))
            ],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking-accepted',
        );
    }
}

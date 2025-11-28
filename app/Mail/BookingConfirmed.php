<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BookingConfirmed extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;

    /**
     * Tạo instance mailable
     */
    public function __construct($booking)
    {
        $this->booking = $booking;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Xác nhận đặt phòng thành công')
                    ->markdown('emails.booking.confirmed')
                    ->with([
                        'booking' => $this->booking,
                    ]);
    }
}

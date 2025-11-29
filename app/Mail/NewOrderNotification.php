<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewOrderNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $transaction; // Public property to hold transaction data

    /**
     * Create a new message instance.
     *
     * @param array $transaction The new transaction data from Firebase.
     */
    public function __construct(array $transaction)
    {
        $this->transaction = $transaction;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        // Define the email's subject and the view to use for its content
        return $this->subject('New Order Received - Denmark Martinez Funeral Homes')
                    ->view('emails.new_order');
    }
}

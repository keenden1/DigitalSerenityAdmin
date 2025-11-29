<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class StaffAccountCreated extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function build()
    {
        return $this->subject('Welcome to Denmark Martinez Funeral Homes Website - Your Staff Account Details')
                    ->view('admin.staff-created')
                    ->with('data', $this->data);
    }
}

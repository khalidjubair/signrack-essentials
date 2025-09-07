<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class QuoteEmail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * The email data.
     *
     * @var array
     */
    public $emailData;

    /**
     * Create a new message instance.
     *
     * @param  array  $emailData
     * @return void
     */
    public function __construct(array $emailData)
    {
        $this->emailData = $emailData;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $subject = 'Your LED Sign Quote';
        
        // Add customer name to subject if available
        if (!empty($this->emailData['recipient']['name'])) {
            $subject .= ' for ' . $this->emailData['recipient']['name'];
        }
        
        return $this->subject($subject)
            ->view('emails.quote')
            ->attach($this->emailData['pdfPath'], [
                'as' => 'LED_Sign_Quote.pdf',
                'mime' => 'application/pdf',
            ]);
    }
}
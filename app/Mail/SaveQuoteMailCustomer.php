<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class SaveQuoteMailCustomer extends Mailable
{
    use Queueable, SerializesModels;

    public $lead;
    protected $formType;
    public $quote_link;


    /**
     * Create a new message instance.
     *
     * @param  \App\Models\Lead  $lead
     */
    public function __construct($lead, $formType,$quote_link)
    {
        $this->lead = $lead;
        $this->formType = $formType;
        $this->quote_link = $quote_link;
    }

    /** 
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        
        $subject = $this->formType === 'dealer' ? 'Quote Saved by Dealer' : 'Saved and Downloaded: New Quote';

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.save_quote_customer',
            with: [
                'quote_link' => $this->quote_link,
            ],
        );
    } 

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}

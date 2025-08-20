<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactUsMail extends Mailable
{
    use Queueable, SerializesModels;
    protected $name , $email , $phoneNumber;
    /**
     * Create a new message instance.
     */
    public function __construct($name , $email , $phoneNumber)
    {
        $this->name = $name;
        $this->email = $email;
        $this->phoneNumber = $phoneNumber;
    }

    /**
     * Get the message envelope.
     */
//    public function envelope(): Envelope
//    {
//        return new Envelope(
//            subject: 'Contact Us Mail',
//        );
//    }

    /**
     * Get the message content definition.
     */
//    public function content(): Content
//    {
//        return new Content(
//            view: 'view.name',
//        );
//    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
//    public function attachments(): array
//    {
//        return [];
//    }
    public function build()
    {
        return $this->view('emails.contactus')
            ->with([
                'name' => $this->name,
                'email' => $this->email,
                'phoneNumber' => $this->phoneNumber
            ])
            ->subject('User Contact')
            ->from($this->email, $this->name)
            ->withSwiftMessage(function ($message) {
                $message->setBody("<div style='text-align:center; font-weight:bold;'>Name: {$this->name}, Email: {$this->email}, Phone Number: {$this->phoneNumber}</div>", 'text/html');
            })
            ->replyTo($this->email);
    }






}

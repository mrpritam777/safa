<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SafMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $subjectText;
    public string $greeting;
    public array $lines;
    public ?string $actionText;
    public ?string $actionUrl;

    public function __construct(
        string $subject,
        string $greeting,
        array $lines = [],
        ?string $actionText = null,
        ?string $actionUrl = null
    ) {
        $this->subjectText = $subject;
        $this->greeting = $greeting;
        $this->lines = $lines;
        $this->actionText = $actionText;
        $this->actionUrl = $actionUrl;
    }

    public function build()
    {
        return $this->subject($this->subjectText)->view('emails.saf');
    }
}
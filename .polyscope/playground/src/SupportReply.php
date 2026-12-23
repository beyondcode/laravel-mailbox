<?php

namespace BeyondCode\Mailbox\Playground;

use Illuminate\Mail\Mailable;
use Symfony\Component\Mime\Email;

class SupportReply extends Mailable
{
    public function __construct(public ?string $originalSubject)
    {
    }

    public function build()
    {
        return $this->from('support@playground.test', 'Playground support')
            ->subject("Re: $this->originalSubject")
            ->html('<p>Thanks, we received your email.</p>')
            ->withSymfonyMessage(function (Email $message) {
                $message->getHeaders()->addTextHeader('Auto-Submitted', 'auto-replied');
            });
    }
}

<?php

namespace BeyondCode\Mailbox\Playground;

use BeyondCode\Mailbox\InboundEmail;

class SupportMailbox
{
    public function __invoke(InboundEmail $email)
    {
        MailboxCall::record('to (replies)', $email);

        // The log driver feeds every sent email back in, so replying to replies could loop.
        if (! $email->isAutoReply()) {
            $email->reply(new SupportReply($email->subject()));
        }
    }
}

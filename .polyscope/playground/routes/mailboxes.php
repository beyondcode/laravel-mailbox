<?php

use BeyondCode\Mailbox\Facades\Mailbox;
use BeyondCode\Mailbox\InboundEmail;
use BeyondCode\Mailbox\Playground\MailboxCall;
use BeyondCode\Mailbox\Playground\SupportMailbox;

Mailbox::from('{name}@sender.test', function (InboundEmail $email, $name) {
    MailboxCall::record('from', $email, ['name' => $name]);
});

Mailbox::cc('cc@playground.test', function (InboundEmail $email) {
    MailboxCall::record('cc', $email);
});

Mailbox::bcc('bcc@playground.test', function (InboundEmail $email) {
    MailboxCall::record('bcc', $email);
});

Mailbox::subject('Order {number}', function (InboundEmail $email, $number) {
    MailboxCall::record('subject', $email, ['number' => $number]);
})->where('number', '[0-9]+');

// Mailboxes that send mail come last: the log driver feeds that mail straight back into the router,
// which clears the parameters captured by the mailboxes registered after them.
Mailbox::to('support@playground.test', SupportMailbox::class);

Mailbox::to('forward@playground.test', function (InboundEmail $email) {
    MailboxCall::record('to (forwards)', $email);

    $email->forward('archive@playground.test');
});

Mailbox::fallback(function (InboundEmail $email) {
    MailboxCall::record('fallback', $email);
});

Mailbox::catchAll(function (InboundEmail $email) {
    MailboxCall::record('catch-all', $email);
});

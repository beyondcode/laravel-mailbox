<?php

namespace BeyondCode\Mailbox\Playground;

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Request as SymfonyRequest;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;

class EmailSimulator
{
    /**
     * Deliver an email the way the driver's provider would, and return the HTTP status it got.
     */
    public function deliver(string $driver, array $input): int
    {
        if ($driver === 'log') {
            Mail::send([], [], fn (Message $message) => $this->compose($message->getSymfonyMessage(), $input));

            return 200;
        }

        $mime = $this->compose(new Email, $input)->toString();

        // Symfony leaves Bcc out of the MIME source.
        if ($input['bcc']) {
            $mime = "Bcc: {$input['bcc']}\r\n$mime";
        }

        return $this->post($this->webhookRequest($driver, $mime));
    }

    protected function compose(Email $email, array $input): Email
    {
        $email->getHeaders()->addIdHeader('Message-ID', Str::random().'@playground.test');

        $email->from($input['from'])
            ->to(...$this->addresses($input['to']))
            ->cc(...$this->addresses($input['cc']))
            ->bcc(...$this->addresses($input['bcc']))
            ->subject($input['subject'] ?? '')
            ->text($input['text'])
            ->html($input['html']);

        if ($input['attachment']) {
            $email->attach("id,total\n1,99.00\n", 'invoice.csv', 'text/csv');
        }

        return $email;
    }

    protected function addresses(?string $list): array
    {
        return Address::createArray(array_filter(array_map('trim', explode(',', $list ?? ''))));
    }

    protected function webhookRequest(string $driver, string $mime): SymfonyRequest
    {
        $path = '/'.config('mailbox.path')."/$driver";

        if ($driver === 'mailgun') {
            $timestamp = (string) time();
            $token = Str::random(50);

            return SymfonyRequest::create("$path/mime", 'POST', [
                'body-mime' => $mime,
                'timestamp' => $timestamp,
                'token' => $token,
                'signature' => hash_hmac('sha256', $timestamp.$token, config('mailbox.services.mailgun.key')),
            ]);
        }

        $server = [
            'PHP_AUTH_USER' => config('mailbox.basic_auth.username'),
            'PHP_AUTH_PW' => config('mailbox.basic_auth.password'),
        ];

        return match ($driver) {
            'postmark' => SymfonyRequest::create($path, 'POST', [], [], [], $server + ['CONTENT_TYPE' => 'application/json'], json_encode(['RawEmail' => $mime])),
            'sendgrid' => SymfonyRequest::create($path, 'POST', ['email' => $mime], [], [], $server),
            'mailcare' => SymfonyRequest::create($path, 'POST', [], [], [], $server + ['CONTENT_TYPE' => 'message/rfc2822'], $mime),
        };
    }

    /**
     * Run the webhook through the HTTP kernel, so routing, authentication and validation all apply.
     */
    protected function post(SymfonyRequest $request): int
    {
        $current = request();

        try {
            return app(Kernel::class)->handle(Request::createFromBase($request))->getStatusCode();
        } finally {
            app()->instance('request', $current);
        }
    }
}

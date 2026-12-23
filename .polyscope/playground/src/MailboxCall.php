<?php

namespace BeyondCode\Mailbox\Playground;

use BeyondCode\Mailbox\InboundEmail;
use Illuminate\Database\Eloquent\Model;

class MailboxCall extends Model
{
    protected $table = 'playground_mailbox_calls';

    protected $guarded = [];

    protected $casts = ['parameters' => 'array'];

    public static function record(string $mailbox, InboundEmail $email, array $parameters = []): void
    {
        static::create([
            'mailbox' => $mailbox,
            'message_id' => $email->id(),
            'parameters' => $parameters,
        ]);
    }

    public function label(): string
    {
        $parameters = collect($this->parameters)->map(fn ($value, $name) => "$name: $value")->implode(', ');

        return $parameters ? "$this->mailbox ($parameters)" : $this->mailbox;
    }
}

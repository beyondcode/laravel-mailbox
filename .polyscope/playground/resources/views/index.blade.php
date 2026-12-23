@extends('playground::layout')

@section('content')
    @if (request('status'))
        <div class="notice {{ request('status') == 200 && request('stored') > 0 ? '' : 'failed' }}">
            The {{ request('driver') }} driver answered with status {{ request('status') }} and stored {{ request('stored') }} {{ Str::plural('email', (int) request('stored')) }}.
        </div>
    @endif

    <div class="columns">
        <section>
            <h2>Receive an email</h2>
            <form method="post" action="{{ route('playground.store', [], false) }}">
                <label>Driver
                    <select name="driver">
                        @foreach (['log', 'mailgun', 'postmark', 'sendgrid', 'mailcare'] as $driver)
                            <option @selected(request('driver') === $driver)>{{ $driver }}</option>
                        @endforeach
                    </select>
                </label>
                <label>From <input type="email" name="from" value="{{ request('from', 'jane@sender.test') }}" required></label>
                <label>To <input type="email" name="to" value="{{ request('to', 'support@playground.test') }}" multiple required></label>
                <label>Cc <input type="email" name="cc" value="{{ request('cc') }}" multiple></label>
                <label>Bcc (webhook drivers only) <input type="email" name="bcc" value="{{ request('bcc') }}" multiple></label>
                <label>Subject <input name="subject" value="{{ request('subject', 'Hello') }}"></label>
                <label>Text <textarea name="text" rows="4" required>Hi there!

> An earlier message</textarea></label>
                <label>HTML <textarea name="html" rows="2"><p>Hi <strong>there</strong>!</p></textarea></label>
                <label><input type="checkbox" name="attachment" value="1"> Attach invoice.csv</label>
                <button>Receive email</button>
            </form>
        </section>

        <div class="stack">
            <section>
                <h2>Stored emails</h2>
                @if ($emails->isEmpty())
                    <p class="muted">Nothing stored yet. Receive an email to see which mailboxes it matches.</p>
                @else
                    <table>
                        <tr><th>Subject</th><th>From</th><th>Matched mailboxes</th></tr>
                        @foreach ($emails as $email)
                            <tr>
                                <td><a href="{{ route('playground.show', $email->id, false) }}">{{ $email->subject() ?: '(no subject)' }}</a></td>
                                <td>{{ $email->from() }}</td>
                                <td>
                                    @foreach ($calls->get($email->message_id, []) as $call)
                                        <span class="badge">{{ $call->label() }}</span>
                                    @endforeach
                                </td>
                            </tr>
                        @endforeach
                    </table>
                @endif
            </section>

            <section>
                <h2>Registered mailboxes</h2>
                <table>
                    <tr><th>Mailbox</th><th>What it does</th><th></th></tr>
                    @foreach ([
                        ['from {name}@sender.test', 'Captures the name', ['from' => 'jane@sender.test', 'to' => 'team@playground.test']],
                        ['to support@playground.test', 'Runs a mailbox class that replies', ['to' => 'support@playground.test']],
                        ['to forward@playground.test', 'Forwards to archive@playground.test', ['to' => 'forward@playground.test']],
                        ['cc cc@playground.test', 'Matches a cc recipient', ['cc' => 'cc@playground.test']],
                        ['bcc bcc@playground.test', 'Matches a bcc recipient', ['bcc' => 'bcc@playground.test']],
                        ['subject Order {number}', 'Captures the number, digits only', ['subject' => 'Order 42']],
                        ['fallback', 'Runs when nothing above matches', ['from' => 'jane@elsewhere.test', 'to' => 'team@playground.test']],
                        ['catch-all', 'Runs for every email', []],
                    ] as [$mailbox, $description, $example])
                        <tr>
                            <td>{{ $mailbox }}</td>
                            <td>{{ $description }}</td>
                            <td><a href="{{ route('playground.index', $example + ['driver' => request('driver', 'log')], false) }}">Fill form</a></td>
                        </tr>
                    @endforeach
                </table>
            </section>
        </div>
    </div>
@endsection

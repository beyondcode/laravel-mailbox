@extends('playground::layout')

@section('content')
    <section>
        <h2>{{ $email->subject() ?: '(no subject)' }}</h2>
        <table>
            <tr>
                <th>Matched mailboxes</th>
                <td>
                    @foreach ($calls as $call)
                        <span class="badge">{{ $call->label() }}</span>
                    @endforeach
                </td>
            </tr>
            <tr><th>id()</th><td>{{ $email->id() }}</td></tr>
            <tr><th>date()</th><td>{{ $email->date() }}</td></tr>
            <tr><th>from()</th><td>{{ $email->from() }}</td></tr>
            <tr><th>fromName()</th><td>{{ $email->fromName() }}</td></tr>
            @foreach (['to', 'cc', 'bcc'] as $field)
                <tr><th>{{ $field }}()</th><td>{{ collect($email->$field())->map->getEmail()->implode(', ') }}</td></tr>
            @endforeach
            <tr><th>text()</th><td><pre>{{ $email->text() }}</pre></td></tr>
            <tr><th>visibleText()</th><td><pre>{{ $email->visibleText() }}</pre></td></tr>
            <tr><th>html()</th><td>@if ($email->isHtml())<iframe sandbox srcdoc="{{ $email->html() }}" title="HTML body"></iframe>@endif</td></tr>
            <tr>
                <th>attachments()</th>
                <td>
                    @foreach ($email->attachments() as $attachment)
                        <div>{{ $attachment->getFilename() }} ({{ $attachment->getContentType() }}, {{ strlen($attachment->getContent()) }} bytes)</div>
                    @endforeach
                </td>
            </tr>
            <tr><th>isAutoReply()</th><td>{{ $email->isAutoReply() ? 'true' : 'false' }}</td></tr>
            <tr><th>Raw message</th><td><pre>{{ $email->message }}</pre></td></tr>
        </table>
    </section>
@endsection

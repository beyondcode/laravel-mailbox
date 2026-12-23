<?php

namespace BeyondCode\Mailbox\Playground;

use BeyondCode\Mailbox\InboundEmail;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PlaygroundController extends Controller
{
    public function index()
    {
        return view('playground::index', [
            'emails' => InboundEmail::latest('id')->limit(50)->get(),
            'calls' => MailboxCall::all()->groupBy('message_id'),
        ]);
    }

    public function store(Request $request, EmailSimulator $simulator)
    {
        $driver = $request->input('driver');
        $before = InboundEmail::count();

        $status = $simulator->deliver($driver, [
            'attachment' => $request->boolean('attachment'),
        ] + $request->only('from', 'to', 'cc', 'bcc', 'subject', 'text', 'html'));

        $stored = InboundEmail::count() - $before;

        return redirect()->away(route('playground.index', compact('driver', 'status', 'stored'), false));
    }

    public function show($id)
    {
        $email = InboundEmail::findOrFail($id);

        return view('playground::show', [
            'email' => $email,
            'calls' => MailboxCall::where('message_id', $email->message_id)->get(),
        ]);
    }
}

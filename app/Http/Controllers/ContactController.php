<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactMessageRequest;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    /** Handle the "Send us a message" form on /contact. */
    public function store(ContactMessageRequest $request): RedirectResponse
    {
        $message = $request->validated();

        // TODO: deliver $message to the secretariat, e.g.
        //   Mail::to(config('contact.email'))->send(new ContactMessage($message));
        // Mail isn't set up yet, so for now the message is validated and then dropped:
        // nothing is sent or stored.

        return redirect()
            ->to(route('contact').'#send-message')
            ->with('contact_sent', $message['name']);
    }
}

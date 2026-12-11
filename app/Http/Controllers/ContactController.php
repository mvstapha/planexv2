<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('contact');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $recipient = config('services.contact.email');

        if (! $recipient || config('mail.default') === 'log') {
            return back()->withInput()->withErrors([
                'contact' => 'Le formulaire n’est pas encore relié à une boîte de réception. Réessayez après sa configuration.',
            ]);
        }

        Mail::raw(
            "Message de {$validated['name']} ({$validated['email']})\n\nSujet : {$validated['subject']}\n\n{$validated['message']}",
            function ($mail) use ($recipient, $validated): void {
                $mail->to($recipient)
                    ->replyTo($validated['email'], $validated['name'])
                    ->subject('Planex — '.$validated['subject']);
            },
        );

        return redirect()->route('contact')->with('success', 'Votre message a été envoyé. Merci.');
    }
}

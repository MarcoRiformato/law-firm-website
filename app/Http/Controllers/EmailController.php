<?php

namespace App\Http\Controllers;

use App\Mail\SendMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmailController extends Controller
{
    public function send(Request $request)
    {
        // Honeypot: bots fill every field. Pretend success, send nothing.
        if (filled($request->input('website'))) {
            return back()->with('success', 'Grazie, la tua richiesta è stata inviata. Ti risponderemo al più presto.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'surname' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email:rfc,filter', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'message' => ['required', 'string', 'max:5000'],
            'privacy' => ['accepted'],
        ], [
            'email' => 'Inserisci un indirizzo email valido.',
            'privacy.accepted' => 'Per inviare la richiesta devi dichiarare di aver letto l\'informativa privacy.',
        ]);

        try {
            Mail::to(config('mail.contact_recipient'))->send(new SendMail($data));
        } catch (\Throwable $e) {
            Log::error('Invio form contatti fallito: '.$e->getMessage());

            return back()->withErrors([
                'message' => 'Si è verificato un errore durante l\'invio. Riprova più tardi oppure scrivici a '.config('mail.contact_recipient').'.',
            ]);
        }

        return back()->with('success', 'Grazie, la tua richiesta è stata inviata. Ti risponderemo al più presto.');
    }
}

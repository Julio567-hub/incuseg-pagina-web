<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactReceived;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(Request $request): View
    {
        return view('pages.contacto', [
            'selected' => $request->query('servicio', ''),
        ]);
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        // Honeypot: si el campo oculto viene lleno es un bot → respondemos "ok" sin guardar
        if ($request->filled('website')) {
            return redirect()->route('contacto')->with('sent', true);
        }

        $message = ContactMessage::create($request->safe()->except('website') + [
            'ip' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
        ]);

        try {
            Mail::to(config('incuseg.mail_to'))->send(new ContactReceived($message));
        } catch (\Throwable $e) {
            // El mensaje ya quedó en la base de datos; solo registramos el fallo del correo
            Log::warning('No se pudo enviar el correo de contacto', ['id' => $message->id, 'error' => $e->getMessage()]);
        }

        return redirect()->route('contacto')->with('sent', true);
    }
}

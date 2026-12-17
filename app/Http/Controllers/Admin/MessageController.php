<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Mensajes del formulario de contacto del sitio. */
class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $pending = $request->query('ver') !== 'todos';

        return view('admin.messages.index', [
            'messages' => ContactMessage::when($pending, fn ($q) => $q->whereNull('atendido_at'))
                ->latest()->paginate(20)->withQueryString(),
            'pending' => $pending,
        ]);
    }

    public function toggle(ContactMessage $message): RedirectResponse
    {
        $message->forceFill(['atendido_at' => $message->atendido_at ? null : now()])->save();

        return back()->with('status', $message->atendido_at ? 'Marcado como atendido.' : 'Marcado como pendiente.');
    }
}

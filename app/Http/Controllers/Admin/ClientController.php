<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\ClientRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->query('q');

        return view('admin.clients.index', [
            'clients' => User::clientes()
                ->when($q, fn ($query) => $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")
                    ->orWhere('empresa', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('ruc', 'like', "%{$q}%")))
                ->withCount('operations')
                ->orderBy('empresa')
                ->paginate(20)->withQueryString(),
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        return view('admin.clients.form', ['client' => new User(['activo' => true])]);
    }

    public function store(ClientRequest $request): RedirectResponse
    {
        $client = User::create($request->validated() + ['role' => Role::Cliente, 'activo' => $request->boolean('activo')]);

        return redirect()->route('admin.clients.edit', $client)->with('status', 'Cliente creado. Entréguele su correo y contraseña.');
    }

    public function edit(User $client): View
    {
        $this->ensureClient($client);

        return view('admin.clients.form', [
            'client' => $client,
            'operations' => $client->operations()->latest('programada_at')->limit(10)->get(),
        ]);
    }

    public function update(ClientRequest $request, User $client): RedirectResponse
    {
        $this->ensureClient($client);

        $data = $request->validated();
        if (empty($data['password'])) {
            unset($data['password']); // no cambiar la contraseña
        }
        $data['activo'] = $request->boolean('activo');

        $client->update($data);

        return back()->with('status', 'Cliente actualizado.');
    }

    /** Los admins no se editan desde aquí (se crean con php artisan incuseg:admin). */
    private function ensureClient(User $user): void
    {
        abort_if($user->isAdmin(), 404);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OperationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\OperationRequest;
use App\Models\Operation;
use App\Models\OperationDocument;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OperationController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only('estado', 'q', 'cliente');

        return view('admin.operations.index', [
            'operations' => Operation::with('cliente')->withCount('documents')
                ->filter($filters)
                ->when($filters['cliente'] ?? null, fn ($q, $id) => $q->where('user_id', $id))
                ->latest('programada_at')
                ->paginate(20)->withQueryString(),
            'filters' => $filters,
            'clients' => User::clientes()->orderBy('empresa')->get(['id', 'empresa', 'name']),
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.operations.form', [
            'operation' => new Operation([
                'user_id' => $request->query('cliente'),
                'estado' => OperationStatus::Programada,
            ]),
            'clients' => User::clientes()->where('activo', true)->orderBy('empresa')->get(['id', 'empresa', 'name']),
        ]);
    }

    public function store(OperationRequest $request): RedirectResponse
    {
        $operation = Operation::create($request->validated());

        return redirect()->route('admin.operations.edit', $operation)->with('status', 'Operación registrada. Ya puede adjuntar documentos.');
    }

    public function edit(Operation $operation): View
    {
        return view('admin.operations.form', [
            'operation' => $operation->load('documents.uploader'),
            'clients' => User::clientes()->orderBy('empresa')->get(['id', 'empresa', 'name']),
        ]);
    }

    public function update(OperationRequest $request, Operation $operation): RedirectResponse
    {
        $operation->update($request->validated());

        return back()->with('status', 'Operación actualizada.');
    }

    public function destroy(Operation $operation): RedirectResponse
    {
        // Borra los archivos uno a uno (dispara OperationDocument::deleted)
        $operation->documents->each->delete();
        $operation->delete();

        return redirect()->route('admin.operations.index')->with('status', 'Operación eliminada.');
    }

    public function upload(Request $request, Operation $operation): RedirectResponse
    {
        $request->validate([
            'archivo' => ['required', 'file', 'max:10240', 'mimes:pdf,jpg,jpeg,png,webp,xlsx,xls,docx,doc'],
        ], [
            'archivo.required' => 'Seleccione un archivo.',
            'archivo.max' => 'El archivo no puede pesar más de 10 MB.',
            'archivo.mimes' => 'Formato no permitido (PDF, imagen, Excel o Word).',
        ]);

        $file = $request->file('archivo');

        $operation->documents()->create([
            'uploaded_by' => $request->user()->id,
            'nombre' => mb_substr($file->getClientOriginalName(), 0, 255),
            // Nombre aleatorio en disco: evita colisiones y nombres maliciosos
            'path' => $file->store("operaciones/{$operation->id}", 'local'),
            'mime' => $file->getMimeType(),
            'size' => $file->getSize(),
        ]);

        return back()->with('status', 'Documento adjuntado.');
    }

    public function deleteDocument(OperationDocument $document): RedirectResponse
    {
        $document->delete();

        return back()->with('status', 'Documento eliminado.');
    }
}

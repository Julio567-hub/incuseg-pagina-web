<?php

namespace App\Http\Controllers\Portal;

use App\Enums\OperationStatus;
use App\Http\Controllers\Controller;
use App\Models\Operation;
use App\Models\OperationDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Portal del cliente: solo ve sus propias operaciones y documentos. */
class PortalController extends Controller
{
    public function dashboard(Request $request): View|RedirectResponse
    {
        if ($request->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $ops = $request->user()->operations();

        $counts = (clone $ops)->selectRaw('estado, count(*) as total')->groupBy('estado')->pluck('total', 'estado');

        return view('portal.dashboard', [
            'counts' => $counts,
            'total' => $counts->sum(),
            'upcoming' => (clone $ops)->whereIn('estado', [OperationStatus::Programada->value, OperationStatus::EnCurso->value])
                ->orderBy('programada_at')->limit(5)->get(),
            'recent' => (clone $ops)->latest('updated_at')->limit(5)->get(),
        ]);
    }

    public function operations(Request $request): View|RedirectResponse
    {
        if ($request->user()->isAdmin()) {
            return redirect()->route('admin.operations.index');
        }

        $filters = $request->only('estado', 'q');

        return view('portal.operations.index', [
            'operations' => $request->user()->operations()->filter($filters)
                ->withCount('documents')->latest('programada_at')->paginate(15)->withQueryString(),
            'filters' => $filters,
        ]);
    }

    public function show(Operation $operation): View
    {
        Gate::authorize('view', $operation);

        return view('portal.operations.show', ['operation' => $operation->load('documents')]);
    }

    /** Descarga protegida: los archivos están en storage/app/private, nunca en public/. */
    public function download(OperationDocument $document): StreamedResponse
    {
        Gate::authorize('view', $document->operation);

        abort_unless(Storage::disk('local')->exists($document->path), 404);

        return Storage::disk('local')->download($document->path, $document->nombre);
    }
}

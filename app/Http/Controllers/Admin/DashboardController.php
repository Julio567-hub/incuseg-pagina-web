<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OperationStatus;
use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Operation;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'clients' => User::clientes()->count(),
            'activeOps' => Operation::whereIn('estado', [OperationStatus::Programada->value, OperationStatus::EnCurso->value])->count(),
            'incidents' => Operation::where('estado', OperationStatus::Novedad->value)->count(),
            'pendingMessages' => ContactMessage::whereNull('atendido_at')->count(),
            'recent' => Operation::with('cliente')->latest('updated_at')->limit(8)->get(),
        ]);
    }
}

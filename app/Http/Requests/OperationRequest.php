<?php

namespace App\Http\Requests;

use App\Enums\OperationStatus;
use App\Enums\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OperationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', Rule::exists('users', 'id')->where('role', Role::Cliente->value)],
            'servicio' => ['required', Rule::in(array_keys(config('incuseg.services')))],
            'referencia' => ['required', 'string', 'max:100'],
            'origen' => ['nullable', 'string', 'max:150'],
            'destino' => ['nullable', 'string', 'max:150'],
            'programada_at' => ['nullable', 'date'],
            'estado' => ['required', Rule::enum(OperationStatus::class)],
            'observaciones' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'Seleccione el cliente.',
            'user_id.exists' => 'El cliente seleccionado no es válido.',
            'referencia.required' => 'Ingrese la referencia (contenedor, booking, placa…).',
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        $client = $this->route('client'); // null al crear

        return [
            'name' => ['required', 'string', 'max:120'],
            'empresa' => ['required', 'string', 'max:150'],
            'ruc' => ['nullable', 'digits_between:10,13'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($client)],
            'telefono' => ['nullable', 'regex:/^[\d\s+()-]{7,20}$/'],
            // Al crear es obligatoria; al editar, vacía = no cambiar
            'password' => [$client ? 'nullable' : 'required', 'confirmed', Password::min(8)->letters()->numbers()],
            'activo' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Ya existe un usuario con ese correo.',
            'ruc.digits_between' => 'El RUC/cédula debe tener entre 10 y 13 dígitos.',
            'password.confirmed' => 'La confirmación de contraseña no coincide.',
        ];
    }
}

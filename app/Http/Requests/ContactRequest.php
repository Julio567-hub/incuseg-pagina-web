<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:120'],
            'empresa' => ['nullable', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'telefono' => ['nullable', 'regex:/^[\d\s+()-]{7,20}$/'],
            'servicio' => ['nullable', Rule::in([...array_keys(config('incuseg.services')), 'otro'])],
            'mensaje' => ['required', 'string', 'min:10', 'max:3000'],
            'website' => ['nullable'], // honeypot
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'Ingrese su nombre.',
            'email.required' => 'Ingrese su correo.',
            'email.email' => 'Ingrese un correo válido.',
            'telefono.regex' => 'Teléfono no válido.',
            'servicio.in' => 'Seleccione un servicio de la lista.',
            'mensaje.required' => 'Cuéntenos su requerimiento.',
            'mensaje.min' => 'Cuéntenos un poco más (mínimo 10 caracteres).',
            'max' => 'El campo es demasiado largo.',
        ];
    }
}

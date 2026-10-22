<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContrasenaDispositivoUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && (string) auth()->user()->rol === '1';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'ciudad'           => ['required', 'string', 'max:150'],
            'edificio'         => ['required', 'string', 'max:150'],
            'piso'             => ['required', 'string', 'max:100'],
            'tipo_dispositivo' => ['required', 'string', 'max:100'],
            'dispositivo'      => ['required', 'string', 'max:150'],
            'ip'               => ['nullable', 'string', 'max:50'],
            'password'         => ['nullable', 'string', 'max:500'],
            'foto'             => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'eliminar_foto'    => ['nullable', 'boolean'],
            'observaciones'    => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'ciudad'           => 'ciudad',
            'edificio'         => 'edificio',
            'piso'             => 'piso',
            'tipo_dispositivo' => 'tipo de dispositivo',
            'dispositivo'      => 'dispositivo',
            'ip'               => 'dirección IP',
            'password'         => 'contraseña',
            'foto'             => 'foto del dispositivo',
            'observaciones'    => 'observaciones',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'max'      => 'El campo :attribute no debe superar el límite permitido.',
            'image'    => 'El archivo de :attribute debe ser una imagen válida (JPG, PNG, WEBP).',
            'mimes'    => 'La :attribute debe ser de tipo jpeg, png, jpg o webp.',
        ];
    }
}

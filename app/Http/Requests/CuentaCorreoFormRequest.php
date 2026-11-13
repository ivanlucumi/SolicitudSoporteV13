<?php

namespace App\Http\Requests;

use App\Models\CuentaCorreo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

abstract class CuentaCorreoFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && (string) auth()->user()->rol === '1';
    }

    abstract protected function cuentaId(): ?int;

    protected function prepareForValidation(): void
    {
        $codigo = trim((string) $this->input('codigo', ''));
        if ($codigo === '' && $this->filled('nombre')) {
            $codigo = Str::slug((string) $this->input('nombre'), '_');
        }

        $encryption = $this->input('encryption');
        if ($encryption === '' || $encryption === 'none') {
            $encryption = null;
        }

        $this->merge([
            'codigo' => Str::limit($codigo !== '' ? Str::slug($codigo, '_') : 'cuenta_' . time(), 60, ''),
            'host' => trim((string) $this->input('host', '')),
            'encryption' => $encryption,
            'username' => $this->filled('username') ? trim((string) $this->input('username')) : null,
            'from_address' => trim((string) $this->input('from_address', '')),
            'from_name' => trim((string) $this->input('from_name', '')),
            'reply_to_address' => $this->filled('reply_to_address') ? trim((string) $this->input('reply_to_address')) : null,
            'aws_region' => $this->filled('aws_region') ? strtolower(trim((string) $this->input('aws_region'))) : null,
            'aws_access_key' => $this->filled('aws_access_key') ? trim((string) $this->input('aws_access_key')) : null,
            'forzar_remitente' => $this->boolean('forzar_remitente'),
            'activo' => $this->boolean('activo'),
            'es_principal' => $this->boolean('es_principal'),
            'es_respaldo' => $this->boolean('es_respaldo'),
            'prioridad' => $this->filled('prioridad') ? (int) $this->input('prioridad') : 10,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $cuentaId = $this->cuentaId();

        return [
            'nombre' => ['required', 'string', 'max:120'],
            'codigo' => [
                'required',
                'string',
                'max:60',
                'regex:/^[a-z0-9_]+$/',
                Rule::unique('cuentas_correo', 'codigo')->ignore($cuentaId),
            ],
            'proveedor' => ['required', Rule::in(array_keys(CuentaCorreo::proveedoresCatalogo()))],
            'host' => ['required', 'string', 'max:190', 'regex:/^[a-zA-Z0-9.-]+$/'],
            'port' => ['required', 'integer', 'between:1,65535'],
            'encryption' => ['nullable', Rule::in(['tls', 'ssl'])],
            'username' => ['nullable', 'string', 'max:190'],
            'password' => ['nullable', 'string', 'max:500'],
            'aws_region' => ['nullable', 'string', 'max:40', 'regex:/^[a-z0-9-]+$/i'],
            'aws_access_key' => ['nullable', 'string', 'max:120'],
            'aws_secret_key' => ['nullable', 'string', 'max:500'],
            'from_address' => ['required', 'email', 'max:190'],
            'from_name' => ['required', 'string', 'max:150'],
            'reply_to_address' => ['nullable', 'email', 'max:190'],
            'forzar_remitente' => ['boolean'],
            'activo' => ['boolean'],
            'es_principal' => ['boolean'],
            'es_respaldo' => ['boolean'],
            'prioridad' => ['required', 'integer', 'between:1,999'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre descriptivo de la cuenta es obligatorio.',
            'codigo.unique' => 'Ya existe otra cuenta de correo con este identificador técnico.',
            'codigo.regex' => 'El identificador técnico solo puede contener letras minúsculas, números y guion bajo.',
            'proveedor.required' => 'Debe seleccionar el proveedor o canal de envío.',
            'proveedor.in' => 'El proveedor seleccionado no es válido.',
            'host.required' => 'El servidor SMTP (Host) es obligatorio.',
            'host.regex' => 'El servidor SMTP debe ser un dominio o dirección IP válida sin espacios.',
            'port.required' => 'El puerto SMTP es obligatorio.',
            'port.between' => 'El puerto SMTP debe estar entre 1 y 65535.',
            'encryption.in' => 'El tipo de cifrado debe ser TLS, SSL o ninguno.',
            'from_address.required' => 'El correo remitente (From) es obligatorio.',
            'from_address.email' => 'El correo remitente debe tener un formato de correo válido.',
            'from_name.required' => 'El nombre visible del remitente es obligatorio.',
            'reply_to_address.email' => 'El correo de respuesta (Reply-To) debe ser válido.',
        ];
    }
}


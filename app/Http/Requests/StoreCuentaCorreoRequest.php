<?php

namespace App\Http\Requests;

use App\Models\CuentaCorreo;
use Illuminate\Validation\Validator;

class StoreCuentaCorreoRequest extends CuentaCorreoFormRequest
{
    protected function cuentaId(): ?int
    {
        return null;
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $proveedor = $this->input('proveedor');
            if ($proveedor !== CuentaCorreo::PROVEEDOR_AMAZON_SES) {
                if (! $this->filled('username')) {
                    $validator->errors()->add('username', 'El usuario SMTP es obligatorio para Hosting u Office 365.');
                }
                if (! $this->filled('password')) {
                    $validator->errors()->add('password', 'La contraseña SMTP es obligatoria al crear esta cuenta.');
                }
            }
        });
    }
}


<?php

namespace App\Http\Requests;

class UpdateCuentaCorreoRequest extends CuentaCorreoFormRequest
{
    protected function cuentaId(): ?int
    {
        $id = $this->route('id');

        return is_numeric($id) ? (int) $id : null;
    }
}


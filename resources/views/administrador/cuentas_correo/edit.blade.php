@extends('layouts.admin')

@section('title', 'Editar Cuenta de Correo')
@section('cabecera', 'Editar Cuenta de Correo Saliente')

@section('content')
<div style="background: #ffffff; border-radius: 8px; padding: 22px; border: 1px solid #DEE2E6; border-top: 4px solid #003F75;">
    <h4 style="margin: 0 0 18px; color: #003F75; font-weight: 700;">
        <i class="fa fa-edit"></i> Editar Cuenta: {{ $cuenta->nombre }}
    </h4>

    <form action="{{ route('admin.cuentas_correo.update', $cuenta->id) }}" method="POST" autocomplete="off">
        @csrf
        @method('PUT')
        @include('administrador.cuentas_correo.partials.form')
    </form>
</div>
@endsection


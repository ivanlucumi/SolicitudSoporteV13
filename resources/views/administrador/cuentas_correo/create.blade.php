@extends('layouts.admin')

@section('title', 'Nueva Cuenta de Correo')
@section('cabecera', 'Registrar Cuenta de Correo Saliente')

@section('content')
<div style="background: #ffffff; border-radius: 8px; padding: 22px; border-top: 4px solid #003F75; border: 1px solid #DEE2E6; border-top-width: 4px;">
    <h4 style="margin: 0 0 18px; color: #003F75; font-weight: 700;">
        <i class="fa fa-plus-circle"></i> Configurar Cuenta de Envío (Hosting Directo, Amazon SES u Office 365)
    </h4>

    <form action="{{ route('admin.cuentas_correo.store') }}" method="POST" autocomplete="off">
        @csrf
        @include('administrador.cuentas_correo.partials.form')
    </form>
</div>
@endsection


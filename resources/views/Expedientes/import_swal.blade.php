@extends('layouts.expedientes')

@section('title', $title ?? 'Resultado de Importación')
@section('cabecera', 'Importación de Expedientes')

@section('content')
<!-- SCRIPT DE SWEETALERT2 LOCAL CON FALLBACK A CDN -->
<script src="{{ asset('js/sweetalert2.all.js') }}"></script>
<script>
if (typeof Swal === 'undefined') {
    var cdnScript = document.createElement('script');
    cdnScript.src = "https://cdn.jsdelivr.net/npm/sweetalert2@11";
    document.head.appendChild(cdnScript);
}
</script>

<style>
.swal-fallback-container {
    max-width: 650px;
    margin: 20px auto;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    overflow: hidden;
}
.swal-fallback-header {
    background-color: {{ ($icon ?? '') === 'error' ? '#991b1b' : (($icon ?? '') === 'warning' ? '#d97706' : '#004182') }};
    color: #ffffff;
    padding: 16px 20px;
    display: flex;
    align-items: center;
    gap: 12px;
}
.swal-fallback-header h3 {
    margin: 0;
    font-size: 17px;
    font-weight: 700;
}
.swal-fallback-body {
    padding: 24px 20px;
}
.swal-fallback-footer {
    padding: 14px 20px;
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
    text-align: right;
}
</style>

<!-- TARJETA DE RESPALDO VISUAL (Garantiza que la pantalla NUNCA se quede en blanco) -->
<div class="swal-fallback-container">
    <div class="swal-fallback-header">
        @if(($icon ?? '') === 'error')
            <i class="fa fa-times-circle fa-2x"></i>
        @elseif(($icon ?? '') === 'warning')
            <i class="fa fa-exclamation-triangle fa-2x"></i>
        @else
            <i class="fa fa-check-circle fa-2x"></i>
        @endif
        <h3>{{ $title ?? 'Resultado de la Importación' }}</h3>
    </div>
    <div class="swal-fallback-body">
        {!! $html ?? '' !!}
    </div>
    <div class="swal-fallback-footer">
        <a href="{{ $redirect ?? route('expediente.registrar.expediente') }}" class="btn btn-primary" style="background-color: #004182; border-color: #004182; font-weight: 600; padding: 8px 20px; border-radius: 6px;">
            <i class="fa fa-arrow-left"></i> Aceptar y Volver
        </a>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    var swalTitle = {!! json_encode($title ?? 'Importación de Expedientes') !!};
    var swalHtml  = {!! json_encode($html ?? '') !!};
    var swalIcon  = {!! json_encode($icon ?? 'info') !!};
    var swalRedirect = {!! json_encode($redirect ?? route('expediente.registrar.expediente')) !!};

    function ejecutarSwal() {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: swalTitle,
                html: swalHtml,
                icon: swalIcon,
                allowOutsideClick: false,
                allowEscapeKey: false,
                confirmButtonText: '<i class="fa fa-arrow-left"></i> Aceptar y Volver',
                confirmButtonColor: '#004182',
                customClass: {
                    popup: 'swal2-modern-popup'
                }
            }).then(function() {
                window.location.href = swalRedirect;
            });
        }
    }

    if (typeof Swal !== 'undefined') {
        ejecutarSwal();
    } else {
        setTimeout(ejecutarSwal, 300);
    }
});
</script>
@endsection

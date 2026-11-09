{{-- Manejador Global de Alertas SweetAlert2 (Éxito, Error, Advertencia, Información y Validación) --}}
@php
    $swalSuccess = session('success') ?? session('message');
    $swalError = session('error') ?? session('message-error');
    $swalWarning = session('warning') ?? session('alert');
    $swalInfo = session('info') ?? session('status');
    $hasValidationErrors = isset($errors) && $errors->any();
@endphp

@if ($swalSuccess || $swalError || $swalWarning || $swalInfo || $hasValidationErrors)
    <script>
        (function() {
            function dispararAlertaSweetAlert() {
                if (typeof Swal === 'undefined') {
                    // Si SweetAlert aún no se ha cargado en el navegador, esperar 60ms
                    setTimeout(dispararAlertaSweetAlert, 60);
                    return;
                }

                @if ($swalSuccess)
                    Swal.fire({
                        icon: 'success',
                        title: '¡Operación Exitosa!',
                        text: {!! json_encode($swalSuccess) !!},
                        timer: 3500,
                        timerProgressBar: true,
                        confirmButtonColor: '#004182',
                        confirmButtonText: '<i class="fa fa-check"></i> Aceptar'
                    });
                @elseif ($swalError)
                    Swal.fire({
                        icon: 'error',
                        title: 'Atención / Error',
                        text: {!! json_encode($swalError) !!},
                        confirmButtonColor: '#004182',
                        confirmButtonText: 'Entendido'
                    });
                @elseif ($swalWarning)
                    Swal.fire({
                        icon: 'warning',
                        title: 'Aviso del Sistema',
                        text: {!! json_encode($swalWarning) !!},
                        confirmButtonColor: '#004182',
                        confirmButtonText: 'Entendido'
                    });
                @elseif ($swalInfo)
                    Swal.fire({
                        icon: 'info',
                        title: 'Información',
                        text: {!! json_encode($swalInfo) !!},
                        confirmButtonColor: '#004182',
                        confirmButtonText: 'Aceptar'
                    });
                @elseif ($hasValidationErrors)
                    @php
                        $errorHtml = '<ul style="text-align: left; margin: 10px 0 0 15px; padding: 0; font-size: 13.5px; color: #334155;">';
                        foreach($errors->all() as $err) {
                            $errorHtml .= '<li style="margin-bottom: 5px;">' . e($err) . '</li>';
                        }
                        $errorHtml .= '</ul>';
                    @endphp
                    Swal.fire({
                        icon: 'error',
                        title: 'Se encontraron errores:',
                        html: {!! json_encode($errorHtml) !!},
                        confirmButtonColor: '#004182',
                        confirmButtonText: 'Corregir'
                    });
                @endif
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', dispararAlertaSweetAlert);
            } else {
                dispararAlertaSweetAlert();
            }
        })();
    </script>
@endif

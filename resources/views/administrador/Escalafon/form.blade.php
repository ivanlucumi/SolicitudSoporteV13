@extends('layouts.admin')

@section('title', 'Consulta Escalafon')
@section('cabecera', 'Consulta y certificacion Escalafon')

@section('content')

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Tarjeta del formulario de búsqueda -->
<div class="container py-4">
    
     {{-- Error personalizado --}}
            @if(session('swal_error'))
            <script>
                Swal.fire({
                    icon: 'error',
                    title: '¡Atención!',
                    html: "{{ session('swal_error') }}",
                    confirmButtonText: 'Aceptar'
                });
            </script>
            @endif
            
           {{-- SweetAlert --}}
            @if(session('swal_error'))
                <script>
                    Swal.fire({
                        title: `<span style="font-size:28px; font-weight:700; color:#1e293b;">
                                    {{ session('swal_error') }}
                                </span>`,
                        html: `<span style="font-size:22px; color:#334155;">
                                    Por favor comuníquese al correo:<br><br>
                                    <strong style="font-size:26px;">
                                        {{ session('correo_solicitud') }}
                                    </strong>
                               </span>`,
                        icon: 'error',
                        confirmButtonText: 'Aceptar',
                        confirmButtonColor: '#2563eb',
                        width: '520px',
                        padding: '2.8rem',
                    });
                </script>
            @endif

            
            {{-- SweetAlert --}}
            @if(session('success') && session('correo_enviado'))
                <script>
                    Swal.fire({
                        title: '<span style="font-size:28px; font-weight:700; color:#1e293b;">¡Correo enviado!</span>',
                        html: '<span style="font-size:24px; color:#334155;">La certificación fue enviada a:<br><br><strong style="font-size:26px;">{{ session('correo_enviado') }}</strong></span>',
                        icon: 'success',
                        confirmButtonText: 'Aceptar',
                        confirmButtonColor: '#2563eb',
                        width: '520px',
                        padding: '2.8rem',
                    });
                </script>
            @endif

<div class="row justify-content-center">

<div class="col-xs-12">

<div class="card card-consulta shadow-lg border-0 rounded-4 animate__animated animate__fadeInDown">

    <!-- HEADER -->
    <div class="card-header header-consulta text-center">

        <h3 class="mb-1">
            <i class="bi bi-search me-2"></i>
            Consulta Escalafón
        </h3>

        <p class="mb-0 small opacity-75">
            Ingrese los datos para consultar su información
        </p>

    </div>

    <!-- BODY -->
        <div class="container-fluid">
            <form method="GET" action="{{ route('admin.consulta.escalafon.form') }}">
                @csrf
    
                <div class="row">
    
                    <!-- Cedula -->
                    <div class="col-md-3">
    
                        <label class="form-label label-form">
                            <i class="bi bi-person-vcard"></i>
                            Número de Cédula
                        </label>
    
                        <div class=" input-group-lg">
    
                            <input 
                            type="number"
                            name="cedula"
                            class="form-control input-form"
                            placeholder="Ingrese su numero"
                            min="1"
                            required>
    
                        </div>
    
                    </div>
    
    
                    <!-- Fecha expedicion -->
                    <div class="col-md-3">
    
                        <label class="form-label label-form">
                            <i class="bi bi-calendar-event"></i>
                            Fecha de Expedición
                        </label>
    
                        <div class=" input-group-lg">
                            
    
                            <input 
                            type="date"
                            name="fecha_expedicion"
                            class="form-control input-form"
                            required>
    
                        </div>
    
                    </div>
    
    
                    <!-- EMAIL NUEVO -->
                    <div class="col-md-6">
    
                        <label class="form-label label-form">
                            <i class="bi bi-envelope"></i>
                            Correo electrónico
                        </label>
    
                        <div class=" input-group-lg">
                            
                            <input 
                            type="email"
                            name="email"
                            class="form-control input-form"
                            placeholder="correo@ejemplo.com">
    
                        </div>
    
                    </div>
    
                </div>
    
    <hr>
                <!-- BOTONES -->
                <div class="d-flex justify-content-center gap-3 mt-5">
    
                    <button type="submit" class="btn btn-consultar px-4">
    
                        <i class="bi bi-search me-2"></i>
                        Consultar
    
                    </button>
    
                    <a href="{{ route('admin.consulta.escalafon.form') }}" class="btn btn-limpiar px-4">
    
                        <i class="bi bi-arrow-clockwise me-2"></i>
                        Limpiar
    
                    </a>
    
                </div>
    
            </form>
            <hr>
        </div>
    

</div>

</div>

</div>

</div>
    
    <hr>

      {{-- RESULTADO --}}
@if(isset($registros) && $registros)

<div class="container py-3 ">

    <div class="row justify-content-center">

        @foreach($registros as $r)

        @php
            if ($empleado && $r->persona_propietario_id == $empleado->id) {
                $persona = $r->propietario ?? $empleado;
                $tipoVinculacion = 'PROPIEDAD';
                $badgeClass = 'bg-success';
            } elseif ($empleado && $r->persona_provisional_id == $empleado->id) {
                $persona = $r->provisional ?? $empleado;
                $tipoVinculacion = 'PROVISIONAL';
                $badgeClass = 'bg-warning text-dark';
            } else {
                $persona = $r->propietario ?? $r->provisional ?? $empleado;
                $tipoVinculacion = $r->provisional ? 'PROVISIONAL' : 'PROPIEDAD';
                $badgeClass = 'bg-secondary';
            }
            $personaCedula = $persona->cedulaE ?? ($empleado->cedulaE ?? '');
        @endphp

        <div class="col-xs-12">


                {{-- HEADER --}}
                <div class="card-header header-escalafon text-center">

                    <h2 class="nombre-funcionario">
                        {{ $persona->nameE ?? '' }} {{ $persona->lastnameE ?? '' }}
                    </h2>

                    <div class="cedula">
                        <i class="bi bi-person-vcard"></i>
                        Cédula: {{ $persona->cedulaE ?? '' }}
                    </div>
                     <div class="text-center">

                            <span class="badge {{ $badgeClass }} badge-vinculacion">
                                {{ $tipoVinculacion }}
                            </span>

                        </div>

                </div>


                {{-- BODY --}}
                <div class="card-body p-5">

                    <div class="row g-4">

                        <div class="col-md-6">
                            <div class="info-item">
                                <i class="bi bi-briefcase"></i>
                                <div>
                                    <label>Cargo</label>
                                    <p>{{ $r->cargo->nombre_cargo ?? '' }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-item">
                                <i class="bi bi-star-fill"></i>
                                <div>
                                    <label>Grado</label>
                                    <p>{{ $r->cargo->grado ?? '' }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-item">
                                <i class="bi bi-building"></i>
                                <div>
                                    <label>Despacho</label>
                                    <p>{{ $r->cargo->despachoJudicial->nombreDespacho ?? '' }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-item">
                                <i class="bi bi-diagram-3"></i>
                                <div>
                                    <label>Circuito</label>
                                    <p>{{ $r->cargo->despachoJudicial->circuito ?? '' }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-item">
                                <i class="bi bi-file-text"></i>
                                <div>
                                    <label>Tipo Acto</label>
                                    <p>{{ $r->escalafon->tipo_acto ?? '' }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-item">
                                <i class="bi bi-hash"></i>
                                <div>
                                    <label>No. Acto</label>
                                    <p>{{ $r->escalafon->numero_acto ?? '' }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-item">
                                <i class="bi bi-calendar-event"></i>
                                <div>
                                    <label>Fecha Acto</label>
                                    <p>{{ optional(optional($r->escalafon)->fecha_acto)->format('d/m/Y') ?? '' }}</p>
                                </div>
                            </div>
                        </div>

                      

                    </div>

                </div>
<hr>

                {{-- FOOTER --}}
                <div class="card-footer text-center bg-white pb-4">
                    @if($tipoVinculacion === 'PROPIEDAD')
                    <div class="d-flex justify-content-center flex-wrap gap-3">
                        <a href="{{ route('public.certificacion.escalafon.descargar.directo', $personaCedula) }}"
                           class="btn btn-descargar" style="background:#16a34a; border-color:#16a34a;" target="_blank">
                            <i class="bi bi-file-earmark-pdf-fill me-1"></i> Descargar Certificado (PDF)
                        </a>

                        @if(!empty($email))
                        <a href="{{ route('admin.certificacion.escalafon.descargar.url', [
                                'cedula' => $personaCedula,
                                'email' => $email
                            ]) }}"
                           class="btn btn-descargar" style="background:#0f2a44;">
                            <i class="bi bi-envelope-fill me-1"></i> Enviar Certificado a {{ $email }}
                        </a>
                        @else
                        <button type="button" class="btn btn-descargar" style="background:#0f2a44;" 
                                onclick="enviarCorreoPromptAdmin('{{ $personaCedula }}')">
                            <i class="bi bi-envelope-fill me-1"></i> Enviar Certificado al Correo
                        </button>
                        @endif
                    </div>
                    @else
                    <div class="alert alert-warning text-center mx-auto" style="max-width: 650px; border-radius: 8px; font-weight: 600; background: #fef3c7; color: #92400e; border: 1px solid #fde68a; padding: 14px 20px;">
                        <i class="bi bi-exclamation-triangle-fill me-2" style="font-size: 18px;"></i>
                        La certificación de escalafón de carrera judicial solo se expide a funcionarios nombrados en <strong>PROPIEDAD</strong>. Los nombramientos en provisionalidad no generan certificado de escalafón.
                    </div>
                    @endif
                </div>
<br>
            

        </div>

        @endforeach

    </div>

</div>
@elseif(request()->filled('cedula'))

<script>
document.addEventListener('DOMContentLoaded', function () {

    Swal.fire({
        icon: 'error',
        title: 'Sin resultados',
        text: 'No se encontró información para la cédula ingresada.',
        confirmButtonText: 'Intentar nuevamente',
        confirmButtonColor: '#dc3545',
        background: '#fff',
        color: '#333',
        iconColor: '#dc3545'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "{{ route('admin.consulta.escalafon.form') }}";
        }
    });

});
</script>

@endif
</div>

<script>
function enviarCorreoPromptAdmin(cedula) {
    Swal.fire({
        title: 'Enviar Certificado al Correo',
        text: 'Ingrese la dirección de correo electrónico a la que desea enviar el certificado:',
        input: 'email',
        inputPlaceholder: 'correo@ejemplo.com',
        showCancelButton: true,
        confirmButtonText: 'Enviar',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#0f2a44',
        inputValidator: (value) => {
            if (!value) {
                return '¡Debe ingresar un correo electrónico!';
            }
        }
    }).then((result) => {
        if (result.isConfirmed && result.value) {
            window.location.href = "{{ url('/administrador/certificado/escalafon/descargar') }}/" + cedula + "?email=" + encodeURIComponent(result.value);
        }
    });
}
</script>

<!-- Estilos personalizados y animaciones mejoradas -->
<style>
    
    /* CARD GENERAL */

.card-escalafon{
border-radius:18px;
transition:all .3s ease;
}

.card-escalafon:hover{
transform:translateY(-5px);
box-shadow:0 20px 40px rgba(0,0,0,.15);
}


/* HEADER */

.header-escalafon{
background:#0f2a44;
color:white;
padding:5px 5px;
border-radius:18px 18px 0 0;
}





/* BADGE */

.badge-vinculacion{
font-size:16px;
padding:10px 20px;
border-radius:30px;
}


/* BOTON */

.btn-descargar{
background:#0f2a44;
color:white;
font-size:18px;
padding:12px 30px;
border-radius:40px;
transition:.3s;
}

.btn-descargar:hover{
background:#163a5c;
transform:scale(1.05);
color:white;
}

.card-no-result{
border-radius:18px;
transition:all .3s ease;
}

.card-no-result:hover{
transform:translateY(-4px);
box-shadow:0 20px 40px rgba(0,0,0,.15);
}

.icono-alerta{
font-size:60px;
color:#0f2a44;
}

.titulo-alerta{
font-size:30px;
font-weight:700;
color:#0f2a44;
margin-bottom:10px;
}

.mensaje-alerta{
font-size:18px;
color:#6c757d;
line-height:1.6;
}

.btn-volver{
background:#0f2a44;
color:white;
padding:10px 25px;
border-radius:30px;
font-size:16px;
transition:.3s;
}

.btn-volver:hover{
background:#1a3c5a;
color:white;
transform:scale(1.05);
}





/* CARD */

.card-consulta{
overflow:hidden;
transition:all .3s ease;
}

.card-consulta:hover{
transform:translateY(-3px);
box-shadow:0 20px 40px rgba(0,0,0,.15);
}


/* HEADER */

.header-consulta{
background:#0f2a44;
color:white;
padding:5px;
}



/* BOTONES */

.btn-consultar{
background:#0f2a44;
color:white;
border-radius:30px;
padding:12px 30px;
font-size:17px;
transition:.3s;
}

.btn-consultar:hover{
background:#1a3c5a;
color:white;
transform:scale(1.05);
}

.btn-limpiar{
background:#ffc107;
border-radius:30px;
padding:12px 30px;
font-size:17px;
}

.btn-limpiar:hover{
background:#ffca2c;
transform:scale(1.05);
}
    
</style>



@endsection
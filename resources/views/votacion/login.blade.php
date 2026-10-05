@extends('votacion.layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card card-candidato mt-4">
            <div class="card-header card-header-custom text-center py-3">
                <h4 class="mb-0"><i class="fa fa-id-card"></i> Validación de Identidad</h4>
            </div>
            <div class="card-body p-4">
                <p class="text-center text-muted mb-4">Ingrese sus datos para validar su habilitación para votar en estas elecciones.</p>
                <form action="{{ route('votacion.auth') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Número de Cédula</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa fa-user"></i></span>
                            <input type="number" name="cedulaE" class="form-control form-control-lg" placeholder="Ej: 123456789" required autocomplete="off">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Fecha de Expedición de la Cédula</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa fa-calendar-alt"></i></span>
                            <input type="date" name="fecha_expedicion" class="form-control form-control-lg" required>
                        </div>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg" style="background-color: #004182; border-color: #004182;">
                            <i class="fa fa-sign-in-alt"></i> Ingresar a Votar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

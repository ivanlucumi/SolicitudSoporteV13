@extends('votacion.layout')

@section('content')
<div class="row mb-4">
    <div class="col-12 text-center">
        <h2 class="fw-bold" style="color: #004182;">Candidatos a Elegir</h2>
        <p class="lead text-muted">Por favor seleccione un único candidato para registrar su voto. Tenga en cuenta que esta acción es definitiva.</p>
        <hr style="max-width: 200px; margin: 0 auto 30px auto; border-top: 3px solid #004182; opacity: 1;">
    </div>
</div>

<div class="row row-cols-1 row-cols-md-4 g-5">
    @forelse($candidatos as $candidato)
    <div class="col">
        <div class="card card-candidato h-100">
            @if($candidato->foto)
            <img src="{{ asset($candidato->foto) }}" class="card-img-top" alt="{{ $candidato->nombre }}" style="border-radius: 10px 10px 0 0; height: 250px; object-fit: cover;">
            @else
            <!-- Espacio reservado para foto -->
            <div class="card-img-top bg-light text-center py-4" style="border-radius: 10px 10px 0 0; height: 250px; display: flex; align-items: center; justify-content: center;">
                <i class="fa fa-user-circle fa-5x text-secondary"></i>
            </div>
            @endif
            
            <div class="card-body text-center d-flex flex-column">
                <h4 class="card-title fw-bold">
                    {{ $candidato->nombre }}
                </h4>
                <hr>
                 <form action="{{ route('votacion.votar') }}" method="POST" onsubmit="return confirm('¿Está seguro de votar por {{ $candidato->nombre }}? Esta acción no se puede deshacer.');">
                    @csrf
                    <input type="hidden" name="candidato_id" value="{{ $candidato->id }}">
                    <button type="submit" class="btn btn-success btn-lg w-100 mt-auto shadow-sm">
                        <i class="fa fa-check-square"></i> Votar por este candidato
                    </button>
                </form>
                <hr>
                <div class="mb-3">
                    <span class="badge bg-warning text-dark p-2" style="font-size: 1.1rem;">
                        <i class="fa fa-chart-bar"></i> {{ $candidato->votos_count }} votos registrados
                    </span>
                </div>
                <div class="card-text text-muted mb-4 flex-grow-1" style="text-align: left; padding: 10px; background: #fcfcfc; border-radius: 5px; border: 1px solid #eee;">
                    {!! $candidato->propuesta ?? '<i>Candidato inscrito para la elección.</i>' !!}
                </div>

               
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-warning text-center">
            <h4><i class="fa fa-exclamation-triangle"></i> ¡Atención!</h4>
            <p class="mb-0">No hay candidatos registrados actualmente en el sistema. Por favor, comuníquese con el administrador.</p>
        </div>
    </div>
    @endforelse
</div>
@endsection

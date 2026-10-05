@extends('layouts.expedientes')
@section('content')
<section class="content-header">
  <h1>Resultados de Votación</h1>
</section>

<section class="content">
  <div class="row">
    <div class="col-md-8 col-md-offset-2">
      <div class="box box-success">
        <div class="box-header with-border">
          <h3 class="box-title">Total de Votos Emitidos: <b>{{ $totalVotos }}</b></h3>
          <a href="{{ route('votacion.candidatos.index') }}" class="btn btn-default pull-right">Volver a Candidatos</a>
        </div>
        <div class="box-body">
          <ul class="list-group">
            @foreach($resultados as $r)
                @php 
                    $porcentaje = $totalVotos > 0 ? round(($r->votos_count / $totalVotos) * 100, 2) : 0; 
                @endphp
                <li class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-xs-2 col-sm-1">
                            @if($r->foto)
                                <img src="{{ asset($r->foto) }}" alt="Foto" class="img-circle img-responsive" style="width: 50px; height: 50px; object-fit: cover;">
                            @else
                                <i class="fa fa-user-circle fa-3x text-muted"></i>
                            @endif
                        </div>
                        <div class="col-xs-10 col-sm-11">
                            <h4>{{ $r->nombre }} <span class="badge pull-right bg-blue">{{ $r->votos_count }} votos ({{ $porcentaje }}%)</span></h4>
                            <div class="progress" style="margin-top:10px; margin-bottom: 0;">
                                <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="{{ $porcentaje }}" aria-valuemin="0" aria-valuemax="100" style="width: {{ $porcentaje }}%">
                                    <span class="sr-only">{{ $porcentaje }}% Complete</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
            @endforeach
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

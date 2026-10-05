@extends('layouts.admin')
@section('content')

<!-- Summernote CSS -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">

<section class="content-header">
  <h1>Gestión de Candidatos para Votaciones</h1>
</section>

<section class="content">
  @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if(session('error'))
      <div class="alert alert-danger">{{ session('error') }}</div>
  @endif
  @if($errors->any())
      <div class="alert alert-danger">
          <ul>
          @foreach($errors->all() as $err)
              <li>{{ $err }}</li>
          @endforeach
          </ul>
      </div>
  @endif

  <div class="row">
    <!-- Formulario para agregar -->
    <div class="col-md-4">
      <div class="box box-primary">
        <div class="box-header with-border">
          <h3 class="box-title">Registrar Nuevo Candidato</h3>
        </div>
        <form action="{{ route('votacion.candidatos.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="box-body">
            <div class="form-group">
              <label>Nombre del Candidato</label>
              <input type="text" name="nombre" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Propuesta, Observaciones o Descripción (Texto Enriquecido)</label>
              <textarea id="summernote" name="propuesta" class="form-control" rows="5"></textarea>
            </div>
            <div class="form-group">
              <label>Foto del Candidato (Opcional)</label>
              <input type="file" name="foto" class="form-control" accept="image/*">
              <small class="text-muted">Formatos: JPG, PNG, GIF. Máx 2MB.</small>
            </div>
          </div>
          <div class="box-footer">
            <button type="submit" class="btn btn-primary">Registrar Candidato</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Lista de candidatos -->
    <div class="col-md-8">
      <div class="box box-info">
        <div class="box-header with-border">
          <h3 class="box-title">Candidatos Actuales</h3>
          <a href="{{ route('votacion.resultados') }}" class="btn btn-success pull-right">Ver Resultados</a>
        </div>
        <div class="box-body">
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>ID</th>
                <th>Foto</th>
                <th>Nombre</th>
                <th>Propuesta</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              @forelse($candidatos as $c)
              <tr>
                <td>{{ $c->id }}</td>
                <td>
                  @if($c->foto)
                    <img src="{{ asset($c->foto) }}" alt="Foto" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                  @else
                    <i class="fa fa-user-circle fa-3x text-muted"></i>
                  @endif
                </td>
                <td>{{ $c->nombre }}</td>
                <td>{!! Str::limit(strip_tags($c->propuesta), 100) !!}</td>
                <td>
                  <form action="{{ route('votacion.candidatos.destroy', $c->id) }}" method="POST" onsubmit="return confirm('¿Eliminar candidato?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-xs btn-danger"><i class="fa fa-trash"></i> Eliminar</button>
                  </form>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="4" class="text-center">No hay candidatos.</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Summernote JS Cargado Dinámicamente -->
<script>
  function loadSummernote() {
      if (window.jQuery) {
          var script = document.createElement('script');
          script.src = 'https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js';
          script.onload = function() {
              window.jQuery('#summernote').summernote({
                  height: 200,
                  placeholder: 'Ingrese la biografía, trayectoria y propuestas del candidato...',
                  toolbar: [
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['font', ['strikethrough']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['view', ['fullscreen', 'codeview']]
                  ]
              });
          };
          document.head.appendChild(script);
      } else {
          setTimeout(loadSummernote, 50);
      }
  }
  document.addEventListener('DOMContentLoaded', loadSummernote);
</script>
@endsection

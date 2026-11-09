@extends('layouts.ReservaSalas')

@section('title', 'Reserva de Sala - ' . ($nombre->sala_nombre ?? ''))

@section('cabecera')
  <span style="font-weight: 700; color: #003162;">
    <i class="fa fa-television" style="color: #004182; margin-right: 6px;"></i>
    {{ $nombre->sala_nombre ?? '' }} &bull; {{ $edificio->nombre_edificio ?? '' }} ({{ $ubicacion->ubicacion_nombre ?? '' }})
  </span>
@endsection

@section('content')

@push('style')
<link rel="stylesheet" href="/fullcalendar/fullcalendar/dist/fullcalendar.css">
<link rel="stylesheet" href="/adminlte/bower_components/select2/dist/css/select2.min.css">
<style>
  /* Calendario Moderno */
  #calendar {
    max-width: 100%;
    margin: 15px auto 30px auto;
    padding: 0 5px;
    background: #ffffff;
  }
  .fc-toolbar {
    margin-bottom: 20px !important;
  }
  .fc-toolbar h2 {
    font-size: 19px !important;
    font-weight: 700 !important;
    color: #003162 !important;
  }
  .fc-button {
    background-color: #004182 !important;
    border-color: #003162 !important;
    color: #ffffff !important;
    background-image: none !important;
    text-shadow: none !important;
    box-shadow: none !important;
    border-radius: 5px !important;
    padding: 6px 14px !important;
    font-weight: 600 !important;
    transition: background-color 0.2s ease !important;
  }
  .fc-button:hover {
    background-color: #002d59 !important;
  }
  .fc-state-active, .fc-state-down {
    background-color: #002244 !important;
  }
  .fc-event {
    background-color: #004182 !important;
    border-color: #003162 !important;
    border-radius: 4px !important;
    padding: 2px 4px !important;
    font-size: 12px !important;
    cursor: pointer !important;
    box-shadow: 0 1px 3px rgba(0,0,0,0.12) !important;
    transition: transform 0.15s ease, box-shadow 0.15s ease !important;
  }
  .fc-event:hover {
    transform: scale(1.02);
    box-shadow: 0 4px 8px rgba(0, 65, 130, 0.25) !important;
  }
  .fc-title, .fc-time {
    color: #ffffff !important;
    font-weight: 600 !important;
  }

  /* Modales Modernos Azul Institucional */
  .modal-modern .modal-content {
    border-radius: 10px;
    overflow: hidden;
    border: 1px solid #cbd5e1;
    box-shadow: 0 15px 35px rgba(0, 65, 130, 0.2);
  }
  .modal-modern .modal-header {
    background-color: #004182;
    color: #ffffff;
    padding: 18px 24px;
    border-bottom: 2px solid #003162;
  }
  .modal-modern .modal-header .close {
    color: #ffffff;
    opacity: 0.85;
    text-shadow: none;
    font-size: 26px;
    margin-top: -3px;
    transition: opacity 0.2s ease;
  }
  .modal-modern .modal-header .close:hover {
    opacity: 1;
  }
  .modal-modern .modal-title {
    color: #ffffff;
    font-weight: 700;
    font-size: 18px;
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0;
  }
  .modal-modern .modal-subtitle {
    color: #e0f2fe;
    font-size: 13px;
    margin: 4px 0 0 0;
  }
  .modal-modern .modal-body {
    padding: 24px;
    background-color: #ffffff;
  }
  .modal-modern .modal-footer {
    background-color: #f8fafc;
    border-top: 1px solid #e2e8f0;
    padding: 16px 24px;
  }

  /* Tarjeta de Resumen en Modal */
  .info-summary-card {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-left: 4px solid #004182;
    border-radius: 6px;
    padding: 14px 18px;
    margin-bottom: 20px;
  }
  .info-summary-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 15px;
    margin-bottom: 15px;
  }
  .info-item-label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    color: #64748b;
    letter-spacing: 0.5px;
    margin-bottom: 4px;
  }
  .info-item-value {
    font-size: 14px;
    font-weight: 600;
    color: #003162;
    word-break: break-word;
  }

  /* Badge de tiempo */
  .badge-time-chip {
    background-color: #004182;
    color: #ffffff;
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
  }

  /* Badge de radicado */
  .badge-radicado-chip {
    background-color: #f1f5f9;
    border: 1px solid #cbd5e1;
    color: #003162;
    font-family: monospace;
    font-size: 14px;
    font-weight: 700;
    padding: 6px 12px;
    border-radius: 6px;
    letter-spacing: 0.5px;
  }

  #loading {
    display: none;
    position: absolute;
    top: 20px;
    right: 30px;
    z-index: 1000;
    background: rgba(0, 49, 98, 0.85);
    color: #ffffff;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
  }
</style>
@endpush

<div class="container-fluid" style="padding: 0;">
  <div id="loading">
    <i class="fa fa-spinner fa-spin"></i> Cargando eventos...
  </div>
  
  <div class="row">
    <div class="col-xs-12">
      <div id="calendar"></div>
    </div>
  </div>
</div>

<!-- ========================================== -->
<!-- MODAL DE NUEVA RESERVA                     -->
<!-- ========================================== -->
<div class="modal fade modal-modern" id="modal" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <form id="form" action="{{ route('reservas.store.salas') }}" method="POST">
        @csrf
        <input type="hidden" name="sala_id" id="sala_id" value="{{ $salon }}">

        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
            <span aria-hidden="true">&times;</span>
          </button>
          <h4 class="modal-title" id="modalLabel">
            <i class="fa fa-calendar-plus-o"></i> Reservar Sala de Audiencias
          </h4>
          <p class="modal-subtitle">
            {{ $nombre->sala_nombre }} &bull; Seleccione los datos del proceso judicial
          </p>
        </div>

        <div class="modal-body">
          <!-- Bloque de Horario Seleccionado -->
          <div class="info-summary-card">
            <div class="row">
              <div class="col-xs-12 col-sm-6">
                <label style="color: #003162; font-size: 12px; font-weight: 700;">
                  <i class="fa fa-clock-o" style="color: #004182;"></i> INICIO DE AUDIENCIA:
                </label>
                <div style="display: flex; gap: 8px;">
                  <input id="fechaI" class="form-control input-sm" type="text" name="fechaI" value="{{ old('fechaI') }}" readonly style="background: #ffffff; font-weight: 600; text-align: center;">
                  <input id="horaI" class="form-control input-sm" type="text" name="horaI" value="{{ old('horaI') }}" readonly style="background: #ffffff; font-weight: 700; color: #004182; text-align: center;">
                </div>
              </div>
              <div class="col-xs-12 col-sm-6">
                <label style="color: #003162; font-size: 12px; font-weight: 700;">
                  <i class="fa fa-clock-o" style="color: #004182;"></i> FINALIZACIÓN DE AUDIENCIA:
                </label>
                <div style="display: flex; gap: 8px;">
                  <input id="fechaF" class="form-control input-sm" type="text" name="fechaF" value="{{ old('fechaF') }}" readonly style="background: #ffffff; font-weight: 600; text-align: center;">
                  <input id="horaF" class="form-control input-sm" type="text" name="horaF" value="{{ old('horaF') }}" readonly style="background: #ffffff; font-weight: 700; color: #004182; text-align: center;">
                </div>
              </div>
            </div>
          </div>

          <!-- Campos del Formulario -->
          <div class="row">
            <div class="col-xs-12 form-group">
              <label for="despacho_id"><i class="fa fa-university text-primary"></i> Despacho Solicitante: <span class="text-danger">*</span></label>
              <select id="despacho_id" name="despacho_id" class="form-control select2" style="width: 100%;" required>
                <option value="">-- Seleccione el despacho que presidirá la audiencia --</option>
                @foreach($despachos as $key => $value)
                  <option value="{{ $key }}" @selected(old('despacho_id') == $key)>{{ $value }}</option>
                @endforeach
              </select>
              <span id="valdespacho_id" class="text-danger" style="display: none; font-size: 12px; font-weight: 600;">
                <i class="fa fa-exclamation-triangle"></i> Debe seleccionar un despacho.
              </span>
            </div>
          </div>

          <div class="row">
            <div class="col-xs-12 form-group">
              <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px;">
                <label for="radicacion" style="margin: 0;"><i class="fa fa-barcode text-primary"></i> Radicado del Proceso (23 dígitos): <span class="text-danger">*</span></label>
                <span id="cantidad" style="font-size: 12px;"></span>
              </div>
              <input type="text" name="radicacion" id="radicacion" value="{{ old('radicacion') }}" class="form-control" placeholder="Ej: 76001310500120240001500" maxlength="23" required autocomplete="off">
              <span id="valRadicado" class="text-danger" style="display: none; font-size: 12px; font-weight: 600;">
                <i class="fa fa-exclamation-triangle"></i> El radicado debe contener exactamente 23 dígitos numéricos.
              </span>
            </div>
          </div>

          <div class="row">
            <div class="col-xs-12 col-sm-6 form-group">
              <label for="nombre_fiscal"><i class="fa fa-user text-primary"></i> Demandante o Fiscalía: <span class="text-danger">*</span></label>
              <input type="text" name="nombre_fiscal" id="nombre_fiscal" value="{{ old('nombre_fiscal') }}" class="form-control" placeholder="Nombre completo o Seccional Fiscalía" required>
              <span id="valFiscal" class="text-danger" style="display: none; font-size: 12px; font-weight: 600;">
                <i class="fa fa-exclamation-triangle"></i> Ingrese el demandante o fiscalía.
              </span>
            </div>
            <div class="col-xs-12 col-sm-6 form-group">
              <label for="nombre_indiciado"><i class="fa fa-gavel text-primary"></i> Demandado o Indiciado: <span class="text-danger">*</span></label>
              <input type="text" name="nombre_indiciado" id="nombre_indiciado" value="{{ old('nombre_indiciado') }}" class="form-control" placeholder="Nombre completo del demandado / indiciado" required>
              <span id="valnombre_indiciado" class="text-danger" style="display: none; font-size: 12px; font-weight: 600;">
                <i class="fa fa-exclamation-triangle"></i> Ingrese el demandado o indiciado.
              </span>
            </div>
          </div>

          <div class="row">
            <div class="col-xs-12 form-group" style="margin-bottom: 0;">
              <label for="description"><i class="fa fa-align-left text-primary"></i> Descripción u Observaciones:</label>
              <textarea id="description" name="description" class="form-control" rows="2" placeholder="Notas sobre requerimientos técnicos, testigos, conexión virtual, etc.">{{ old('description') }}</textarea>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <div class="row">
            <div class="col-xs-6">
              <button type="button" class="btn btn-default btn-block" data-dismiss="modal" style="font-weight: 600; padding: 10px;">
                <i class="fa fa-times"></i> Cancelar
              </button>
            </div>
            <div class="col-xs-6">
              <button type="button" id="reservar" class="btn btn-primary btn-block" style="background-color: #004182; border-color: #003162; font-weight: 600; padding: 10px;">
                <i class="fa fa-calendar-check-o"></i> Confirmar y Reservar
              </button>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ========================================== -->
<!-- MODAL DE VISUALIZACIÓN Y ELIMINACIÓN       -->
<!-- ========================================== -->
<div class="modal fade modal-modern" id="modal_eliminar" tabindex="-1" role="dialog" aria-labelledby="modalEliminarLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title" id="modalEliminarLabel">
          <i class="fa fa-calendar-check-o"></i> Detalle de Reserva &bull; {{ $nombre->sala_nombre }}
        </h4>
        <p class="modal-subtitle">
          Información general de la audiencia programada
        </p>
      </div>

      <div class="modal-body">
        <form id="form-eliminar" action="{{ route('eliminar.reservas.salas') }}" method="POST">
          @csrf
          <input type="hidden" name="id" id="delete_reserva_id" value="">
        </form>

        <!-- Cabecera de Radicado y Horario -->
        <div class="info-summary-card">
          <div class="row">
            <div class="col-xs-12 col-sm-7" style="margin-bottom: 8px;">
              <div class="info-item-label">Radicado del Proceso:</div>
              <div style="display: flex; align-items: center; gap: 8px;">
                <span id="view_radicacion" class="badge-radicado-chip"></span>
                <button type="button" class="btn btn-xs btn-default" onclick="copiarRadicado()" title="Copiar radicado" style="border-radius: 4px;">
                  <i class="fa fa-copy"></i>
                </button>
              </div>
            </div>
            <div class="col-xs-12 col-sm-5 text-right-sm">
              <div class="info-item-label">Horario Programado:</div>
              <div id="view_horario" class="badge-time-chip">
                <i class="fa fa-clock-o"></i> <span id="view_rango_horas"></span>
              </div>
            </div>
          </div>
        </div>

        <!-- Grilla de Detalles -->
        <div class="info-summary-grid">
          <div>
            <div class="info-item-label"><i class="fa fa-university"></i> Despacho Judicial:</div>
            <div id="view_despacho" class="info-item-value"></div>
          </div>
          <div>
            <div class="info-item-label"><i class="fa fa-calendar"></i> Fecha:</div>
            <div id="view_fecha" class="info-item-value"></div>
          </div>
          <div>
            <div class="info-item-label"><i class="fa fa-user"></i> Demandante o Fiscalía:</div>
            <div id="view_fiscal" class="info-item-value"></div>
          </div>
          <div>
            <div class="info-item-label"><i class="fa fa-gavel"></i> Demandado o Indiciado:</div>
            <div id="view_indiciado" class="info-item-value"></div>
          </div>
        </div>

        <!-- Descripción -->
        <div>
          <div class="info-item-label"><i class="fa fa-align-left"></i> Descripción u Observaciones:</div>
          <div id="view_description" style="background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 6px; padding: 12px 14px; font-size: 13px; color: #334155; min-height: 50px;"></div>
        </div>
      </div>

      <div class="modal-footer">
        <div class="row">
          <div class="col-xs-6">
            <button type="button" class="btn btn-default btn-block" data-dismiss="modal" style="font-weight: 600; padding: 10px;">
              <i class="fa fa-times"></i> Cerrar
            </button>
          </div>
          <div class="col-xs-6" id="eliminarRe" style="display: none;">
            <button type="button" id="eliminarEvento" class="btn btn-danger btn-block" style="background-color: #dc2626; border-color: #b91c1c; font-weight: 600; padding: 10px;">
              <i class="fa fa-trash"></i> Eliminar Reserva
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script src="/fullcalendar/moment/moment.js"></script>
<script src="/fullcalendar/fullcalendar/dist/fullcalendar.js"></script>
<script src="/fullcalendar/fullcalendar/dist/locale/es.js"></script>
<script src="/adminlte/bower_components/select2/dist/js/select2.full.min.js"></script>

<script>
  $(function () {
    // Inicializar Select2
    $('.select2').select2({
      dropdownParent: $('#modal')
    });

    // Contador y validador de radicado
    var inputRad = document.getElementById('radicacion');
    inputRad.addEventListener('input', function() {
      this.value = this.value.replace(/[^0-9]/g, '');
      if (this.value.length > 23) {
        this.value = this.value.slice(0, 23);
      }
      var count = this.value.length;
      var label = document.getElementById("cantidad");
      if (count === 23) {
        label.innerHTML = '<span class="text-success" style="font-weight: 700;"><i class="fa fa-check-circle"></i> 23 de 23 dígitos</span>';
      } else {
        label.innerHTML = '<span class="text-danger" style="font-weight: 700;">' + count + ' de 23 dígitos</span>';
      }
    });

    // Inicializar FullCalendar
    $('#calendar').fullCalendar({
      height: 720,
      header: {
        left: 'prev,next today',
        center: 'title',
        right: 'agendaWeek,agendaDay,listDay'
      },
      buttonText: {
        today: 'Hoy',
        month: 'Mes',
        week: 'Semana',
        day: 'Día',
        list: 'Horario del Día'
      },
      events: '/administracion/evento/salas/{{ $salon }}',
      selectable: {{ $reserva ? 'true' : 'false' }},
      selectHelper: true,
      defaultView: 'agendaWeek',
      dayNames: ['Domingo','Lunes', 'Martes', 'Miércoles','Jueves', 'Viernes', 'Sábado'],
      minTime: '07:00:00',
      maxTime: '23:59:00',
      editable: false,
      droppable: false,
      allDaySlot: false,
      loading: function(bool) {
        $('#loading').toggle(bool);
      },
      select: function(start, end) {
        var check = moment(start).format('YYYY-MM-DD');
        var today = moment().format('YYYY-MM-DD');

        if (check < today) {
          Swal.fire({
            icon: 'warning',
            title: 'Fecha No Permitida',
            text: 'No es posible agendar audiencias en fechas pasadas.',
            confirmButtonColor: '#004182'
          });
          return;
        }

        if ({{ $nombre->estado ?? 1 }} == 0) {
          Swal.fire({
            icon: 'warning',
            title: 'Sala Inactiva',
            text: 'Esta sala se encuentra actualmente inhabilitada para nuevas reservas.',
            confirmButtonColor: '#004182'
          });
          return;
        }

        // Limpiar campos
        $('#despacho_id').val('').trigger('change');
        $('#radicacion').val('');
        $('#nombre_fiscal').val('');
        $('#nombre_indiciado').val('');
        $('#description').val('');
        $('#cantidad').html('');

        // Establecer fechas
        $('#fechaI').val(moment(start).format('YYYY-MM-DD'));
        $('#horaI').val(moment(start).format('HH:mm:ss'));
        $('#fechaF').val(moment(end).format('YYYY-MM-DD'));
        $('#horaF').val(moment(end).format('HH:mm:ss'));

        $('#modal').modal('show');
      },
      eventClick: function(event) {
        $('#delete_reserva_id').val(event.id);
        $('#view_radicacion').text(event.radicacion || 'No registrado');
        $('#view_despacho').text(event.despacho || 'Despacho no especificado');
        $('#view_fiscal').text(event.nombre_fiscal || 'No especificado');
        $('#view_indiciado').text(event.nombre_indiciado || 'No especificado');
        $('#view_description').text(event.description || 'Sin observaciones adicionales.');

        var startMoment = moment(event.start);
        var endMoment = moment(event.end);
        $('#view_fecha').text(startMoment.format('dddd, DD [de] MMMM [de] YYYY'));
        $('#view_rango_horas').text(startMoment.format('HH:mm') + ' - ' + endMoment.format('HH:mm'));

        // Permisos de eliminación: creador de la reserva o rol administrador / gestor de salas (1 o 21)
        var currentUserId = {{ auth()->user()->id }};
        var currentUserRole = "{{ auth()->user()->rol }}";
        var canDelete = (event.user_id == currentUserId) || (currentUserRole === '1' || currentUserRole === '21');

        if (canDelete) {
          $('#eliminarRe').show();
        } else {
          $('#eliminarRe').hide();
        }

        $('#modal_eliminar').modal('show');
      }
    });

    // Guardar Reserva con AJAX rápido
    $("#reservar").click(function(e) {
      e.preventDefault();

      var despacho = $("#despacho_id").val();
      if (!despacho || despacho.trim() === '') {
        $("#valdespacho_id").fadeIn().delay(3000).fadeOut();
        return;
      }

      var radicado = $('#radicacion').val();
      if (radicado.length !== 23) {
        $("#valRadicado").fadeIn().delay(3000).fadeOut();
        return;
      }

      var fiscal = $('#nombre_fiscal').val();
      if (!fiscal || fiscal.trim() === '') {
        $("#valFiscal").fadeIn().delay(3000).fadeOut();
        return;
      }

      var indiciado = $('#nombre_indiciado').val();
      if (!indiciado || indiciado.trim() === '') {
        $("#valnombre_indiciado").fadeIn().delay(3000).fadeOut();
        return;
      }

      var btn = $(this);
      btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Guardando...');

      $.ajax({
        url: "{{ route('reservas.store.salas') }}",
        type: 'POST',
        data: $('#form').serialize(),
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(res) {
          $('#modal').modal('hide');
          btn.prop('disabled', false).html('<i class="fa fa-calendar-check-o"></i> Confirmar y Reservar');

          Swal.fire({
            icon: 'success',
            title: '¡Reserva Confirmada!',
            text: 'La sala {{ $nombre->sala_nombre }} fue reservada con éxito.',
            confirmButtonColor: '#004182',
            confirmButtonText: '<i class="fa fa-check"></i> Continuar'
          });

          // Actualizar calendario en tiempo real sin recargar página
          $('#calendar').fullCalendar('refetchEvents');
        },
        error: function(xhr) {
          btn.prop('disabled', false).html('<i class="fa fa-calendar-check-o"></i> Confirmar y Reservar');
          var errorMsg = 'No fue posible completar la reserva.';
          if (xhr.responseJSON && xhr.responseJSON.message) {
            errorMsg = xhr.responseJSON.message;
          }
          Swal.fire({
            icon: 'error',
            title: 'Error de Reserva',
            text: errorMsg,
            confirmButtonColor: '#004182'
          });
        }
      });
    });

    // Eliminar Reserva con Confirmación SweetAlert2 y AJAX
    $("#eliminarEvento").click(function(e) {
      e.preventDefault();
      var reservaId = $('#delete_reserva_id').val();

      Swal.fire({
        title: '¿Desea eliminar esta reserva?',
        text: "La audiencia será cancelada y el horario de la sala quedará disponible.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        confirmButtonText: '<i class="fa fa-trash"></i> Sí, eliminar',
        cancelButtonText: 'Cancelar'
      }).then((result) => {
        if (result.isConfirmed) {
          Swal.fire({
            title: 'Liberando sala...',
            allowOutsideClick: false,
            didOpen: () => {
              Swal.showLoading();
            }
          });

          $.ajax({
            url: "{{ route('eliminar.reservas.salas') }}",
            type: 'POST',
            data: $('#form-eliminar').serialize(),
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(res) {
              $('#modal_eliminar').modal('hide');
              $('#calendar').fullCalendar('refetchEvents');

              Swal.fire({
                icon: 'success',
                title: 'Reserva Eliminada',
                text: 'El horario ha sido liberado correctamente.',
                confirmButtonColor: '#004182'
              });
            },
            error: function(xhr) {
              var errorMsg = 'No fue posible eliminar la reserva.';
              if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMsg = xhr.responseJSON.message;
              }
              Swal.fire({
                icon: 'error',
                title: 'Error al Eliminar',
                text: errorMsg,
                confirmButtonColor: '#004182'
              });
            }
          });
        }
      });
    });
  });

  // Utilidad para copiar radicado al portapapeles
  function copiarRadicado() {
    var rad = $('#view_radicacion').text();
    if (rad && rad !== 'No registrado') {
      navigator.clipboard.writeText(rad).then(function() {
        Swal.fire({
          toast: true,
          position: 'top-end',
          icon: 'success',
          title: 'Radicado copiado',
          showConfirmButton: false,
          timer: 2000
        });
      });
    }
  }
</script>
@endpush

@endsection

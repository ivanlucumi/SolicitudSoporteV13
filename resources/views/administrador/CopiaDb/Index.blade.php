@extends('layouts.admin') 
@section('title', 'Registro de Backups Db')
@section('cabecera', 'Registro de Backups Db')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2 class="fw-bold text-primary mb-1">📀 Bit&aacute;cora de Copias de Seguridad</h2>
            <p class="text-muted mb-0 small">Control de respaldos de bases de datos y sincronización segura con Microsoft Azure.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <!-- BOTÓN GENERAR BACKUP MANUAL Y ENVIAR A AZURE -->
            <button type="button" id="btnGenerarBackupAzure" class="btn btn-primary shadow px-3 py-2" style="font-weight: 600; border-radius: 8px; background: linear-gradient(135deg, #003f75 0%, #0066cc 100%); border: none; font-size: 0.95rem;">
                <i class="fa fa-cloud-upload"></i> Generar Backup Completo y Enviar a Azure ☁️
            </button>
            <span class="badge bg-light text-dark shadow-sm px-3 py-2 border">Últimos Registros: {{ $registros->count() }}</span>
        </div>
    </div>
    
    
    <div class="mb-3 d-flex">
        @php
            $meses = [
                1 => 'Enero',
                2 => 'Febrero',
                3 => 'Marzo',
                4 => 'Abril',
                5 => 'Mayo',
                6 => 'Junio',
                7 => 'Julio',
                8 => 'Agosto',
                9 => 'Septiembre',
                10 => 'Octubre',
                11 => 'Noviembre',
                12 => 'Diciembre',
            ];
        @endphp
        
        <form action="{{ route('copia.exportarExcel') }}" method="GET" class="d-flex gap-2">
            <select name="mes" class="form-select">
                <option value="">-- Mes --</option>
                @foreach ($meses as $num => $nombre)
                    <option value="{{ $num }}">{{ $nombre }}</option>
                @endforeach
            </select>
    
            <select name="anio" class="form-select">
                <option value="">-- Año --</option>
                @for ($y = now()->year; $y >= 2020; $y--)
                    <option value="{{ $y }}">{{ $y }}</option>
                @endfor
            </select>
    
            <button class="btn btn-success">⬇ Exportar Excel</button>
        </form>
    </div>

    

    <!-- Formulario para crear nuevo -->
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-header bg-primary text-white rounded-top-4">
            <h5 class="mb-0">➕ Nuevo Registro</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('copia.store') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Fecha</label>
                    <input type="date" name="fecha_copia" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Servidor</label>
                    <input list="servidores" name="nombre_servidor" class="form-control" placeholder="Seleccione o escriba" required>
                    <datalist id="servidores">
                        @foreach($servidores as $s)
                            <option value="{{ $s }}">
                        @endforeach
                    </datalist>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Base de Datos</label>
                    <input list="basesDatos" name="base_datos" class="form-control" placeholder="Seleccione o escriba" required>
                    <datalist id="basesDatos">
                        @foreach($basesDatos as $b)
                            <option value="{{ $b }}">
                        @endforeach
                    </datalist>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Carpeta</label>
                    <input type="text" name="carpeta" placeholder="Carpeta destino" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Estado</label>
                    <input type="text" name="estado" placeholder="OK" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Azure</label>
                    <input type="text" name="copia_azure" placeholder="SI/NO" class="form-control">
                </div>
                <div class="col-md-12">
                    <label class="form-label fw-semibold">Observaciones</label>
                    <textarea name="observaciones" rows="2" class="form-control" placeholder="Escribe una observación"></textarea>
                </div>
                <br>
                <div class="col-md-12 mt-3 mb-3">
                    <button class="btn btn-lg btn-warning rounded-3 shadow-sm">
                        Guardar Registro 🚀
                    </button>
                </div>
            </form>
        </div>
    </div>
<hr>
    <!-- Tabla de registros -->
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-0">
            <table id="table9" class="table align-middle table-hover mb-0">
                <thead class="table-primary">
                    <tr>
                        <th>📅 Fecha</th>
                        <th>🖥 Servidor</th>
                        <th>🗄 Base Datos</th>
                        <th>📂 Carpeta</th>
                        <th>⚡ Estado</th>
                        <th>☁ Azure</th>
                        <th>📝 Observaciones</th>
                        <th>📅 Fecha Carga</th>
                        <th>✍️ Firma</th>
                        <th class="text-center">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($registros as $r)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($r->fecha_copia)->format('Y-m-d') }}</td>
                        <td class="fw-semibold">{{ $r->nombre_servidor }}</td>
                        <td>{{ $r->base_datos }}</td>
                        <td><span class="badge bg-light text-dark">{{ $r->carpeta }}</span></td>
                        <td>
                            <span class="badge {{ $r->estado == 'OK' ? 'bg-success' : 'bg-danger' }}">
                                {{ $r->estado ?? 'Pendiente' }}
                            </span>
                        </td>
                        <td>{{ $r->copia_azure ?? '❌' }}</td>
                        <td>{{ $r->observaciones }}</td>
                        <td>{{ $r->created_at }}</td>
                        <td>
                            @if($r->firma_quien_verifica)
                                <strong>{{$r->nombre_usuario }}</strong>
                            @else
                                ❌ No firmado
                            @endif
                        </td>
                        <td class="text-center">
                            @if(!$r->firma_quien_verifica)
                                <form action="{{ route('copia.firmar', $r->id) }}" method="POST" class="d-flex flex-column">
                                    @csrf
                                    <input type="text" name="observaciones" placeholder="Observaciones" class="form-control form-control-sm mb-2" required>
                                    <button class="btn btn-success btn-sm rounded-pill">✍️ Firmar</button>
                                </form>
                            @else
                                <span class="badge bg-secondary">Firmado</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">⚠️ No hay registros aún</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
<script src="/js/jquery.js"></script>
<script src="/js/sweetalert2.all.js"></script>
<script src="/tablefilter/tablefilter.js"></script>
<script src="/js/filterNueveCopias.js"></script> 
<!-- Script para generación de Backup a Azure y selectores -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnBackup = document.getElementById('btnGenerarBackupAzure');

    if (btnBackup) {
        btnBackup.addEventListener('click', function () {
            Swal.fire({
                title: '¿Generar Backup Completo y Enviar a Azure?',
                html: `
                    <div class="text-start small text-secondary mt-2">
                        <p class="mb-2">Esta acción realizará un <b>volcado completo de la base de datos</b> institucional mediante <code>--single-transaction</code> (sin bloquear tablas ni suspender el servicio a los usuarios).</p>
                        <p class="mb-2">Una vez generado el archivo <code>.sql</code>, se transmitirá de forma segura al contenedor de <b>Microsoft Azure Blob Storage</b> y se creará automáticamente la entrada en esta bitácora.</p>
                        <div class="alert alert-info py-2 px-3 mb-0" style="font-size: 0.85rem;">
                            <i class="fa fa-info-circle"></i> <b>Seguridad:</b> La aplicación continuará operando normalmente sin interrupciones ni bloqueos de sesión.
                        </div>
                    </div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#003f75',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fa fa-cloud-upload"></i> Sí, Iniciar Backup y Envío',
                cancelButtonText: 'Cancelar',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Estado visual cargando en el botón
                    btnBackup.disabled = true;
                    const originalHtml = btnBackup.innerHTML;
                    btnBackup.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Generando y Enviando a Azure...';

                    // Diálogo modal de progreso
                    Swal.fire({
                        title: 'Generando Copia de Seguridad',
                        html: `
                            <div class="py-3 text-center">
                                <div class="spinner-border text-primary mb-3" style="width: 3.2rem; height: 3.2rem;" role="status">
                                    <span class="visually-hidden">Cargando...</span>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">Volcando base de datos y transfiriendo a Azure Storage...</h6>
                                <p class="text-muted small mb-3">Por favor no cierre ni recargue esta página mientras finaliza la sincronización.</p>
                                <div class="progress" style="height: 6px; border-radius: 4px;">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" style="width: 100%"></div>
                                </div>
                            </div>
                        `,
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false
                    });

                    // Petición AJAX por POST con token CSRF
                    fetch("{{ route('backup.generar') }}", {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(response => {
                        return response.json().then(data => ({ status: response.status, body: data }));
                    })
                    .then(({ status, body }) => {
                        btnBackup.disabled = false;
                        btnBackup.innerHTML = originalHtml;

                        if (body && body.ok) {
                            const d = body.data || {};
                            Swal.fire({
                                icon: 'success',
                                title: '¡Backup Exitoso en Azure!',
                                html: `
                                    <div class="text-start p-3 bg-light rounded-3 mt-2 border small">
                                        <div class="mb-2"><strong>🗄 Archivo:</strong> <code class="text-primary">${d.filename || 'backup_completo.sql'}</code></div>
                                        <div class="mb-2"><strong>📊 Tamaño:</strong> <span class="badge bg-primary text-white">${d.size_mb || '0'} MB</span></div>
                                        <div class="mb-2"><strong>☁ Contenedor Azure:</strong> <span class="badge bg-info text-dark">${d.container || 'Azure'}</span></div>
                                        <div class="mb-2"><strong>📂 Ubicación:</strong> <span class="text-break text-muted font-monospace">${d.blob_path || ''}</span></div>
                                        <div class="mb-2"><strong>⚡ Método:</strong> <span class="text-success fw-semibold">${d.metodo || 'mysqldump'}</span></div>
                                        <div class="mb-0"><strong>⏱ Duración:</strong> ${d.tiempo_segundos || '0'} segundos</div>
                                    </div>
                                    <div class="alert alert-success mt-3 py-2 text-center small mb-0">
                                        <i class="fa fa-check-circle"></i> Registrado correctamente en la bitácora de copias de seguridad.
                                    </div>
                                `,
                                confirmButtonColor: '#003f75',
                                confirmButtonText: '<i class="fa fa-refresh"></i> Aceptar y Actualizar Bitácora'
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            const errorMsg = (body && body.mensaje) ? body.mensaje : 'No se pudo completar el backup. Revise los registros del sistema.';
                            Swal.fire({
                                icon: 'error',
                                title: 'Atención al Generar Backup',
                                html: `<p class="text-danger mb-0">${errorMsg}</p>`,
                                confirmButtonColor: '#d33',
                                confirmButtonText: 'Entendido'
                            });
                        }
                    })
                    .catch(error => {
                        btnBackup.disabled = false;
                        btnBackup.innerHTML = originalHtml;
                        console.error('Error al generar backup:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error de Comunicación',
                            text: 'Ocurrió un fallo en la conexión con el servidor al solicitar el backup. Por favor intente de nuevo.',
                            confirmButtonColor: '#d33',
                            confirmButtonText: 'Cerrar'
                        });
                    });
                }
            });
        });
    }

    // Comprobaciones seguras para elementos opcionales
    const selServ = document.getElementById('selectServidor');
    if (selServ) {
        selServ.addEventListener('change', function() {
            const el = document.getElementById('nuevoServidor');
            if (el) el.classList.toggle('d-none', this.value !== 'nuevo');
        });
    }

    const selBD = document.getElementById('selectBD');
    if (selBD) {
        selBD.addEventListener('change', function() {
            const el = document.getElementById('nuevaBD');
            if (el) el.classList.toggle('d-none', this.value !== 'nuevo');
        });
    }
});
</script>
@endsection

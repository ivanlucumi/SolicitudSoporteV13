<?php

namespace App\Http\Controllers\Administrador;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\EscalafonImport;
use App\Models\EscalafonRegistro;
use App\Models\Cargo;
use App\Models\Empleado;
use App\Models\Escalafon;
use App\Models\Posesion;
use App\Models\Licencia;
use App\Models\Despacho;
use App\Models\Ciudad;
use App\Models\NotaEscalafon;
use App\Models\ObservacionEscalafon;
use App\Models\EscalafonCarrera;
use App\Models\EscalafonDespacho;
use App\Models\EscalafonProvisionalidad;

class EscalafonConsejoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['descargar', 'form', 'EnviarCertificacion', 'descargarDirecto']);
    }

    /**
     * Dashboard / Listado Principal de Administración de Escalafón
     * Permite consultar y filtrar por Ciudad, Especialidad, Despacho, Cargo, Funcionario, etc.
     */
    public function index(Request $request)
    {
        $search       = trim((string)$request->input('search', ''));
        $ciudad       = trim((string)$request->input('ciudad', ''));
        $especialidad = trim((string)$request->input('especialidad', ''));
        $despacho     = trim((string)$request->input('despacho', ''));
        $cargo        = trim((string)$request->input('cargo', ''));
        $tipo         = $request->input('tipo', 'todos');
        $estado       = $request->input('estado', 'todos');

        $query = EscalafonRegistro::with([
            'cargo.despachoJudicial.ciudad',
            'propietario',
            'propietarioPorCedula',
            'provisional',
            'provisionalPorCedula',
            'escalafon',
            'posesion',
            'licencia',
            'notas',
            'observacionesRel',
        ]);

        // Filtro de búsqueda libre (Cédula, Nombres, Cargo, Despacho, Acto, Especialidad, Ciudad)
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('propietario', function ($qp) use ($search) {
                    $qp->where('cedulaE', 'LIKE', "%{$search}%")
                       ->orWhere('nameE', 'LIKE', "%{$search}%")
                       ->orWhere('lastnameE', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('propietarioPorCedula', function ($qp) use ($search) {
                    $qp->where('cedulaE', 'LIKE', "%{$search}%")
                       ->orWhere('nameE', 'LIKE', "%{$search}%")
                       ->orWhere('lastnameE', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('provisional', function ($qprov) use ($search) {
                    $qprov->where('cedulaE', 'LIKE', "%{$search}%")
                          ->orWhere('nameE', 'LIKE', "%{$search}%")
                          ->orWhere('lastnameE', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('provisionalPorCedula', function ($qprov) use ($search) {
                    $qprov->where('cedulaE', 'LIKE', "%{$search}%")
                          ->orWhere('nameE', 'LIKE', "%{$search}%")
                          ->orWhere('lastnameE', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('cargo', function ($qc) use ($search) {
                    $qc->where('nombre_cargo', 'LIKE', "%{$search}%")
                       ->orWhere('codigo_cargo', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('cargo.despachoJudicial', function ($qd) use ($search) {
                    $qd->where('nombreDespacho', 'LIKE', "%{$search}%")
                       ->orWhere('codigoDespacho', 'LIKE', "%{$search}%")
                       ->orWhere('circuito', 'LIKE', "%{$search}%")
                       ->orWhere('especialidad', 'LIKE', "%{$search}%")
                       ->orWhereHas('ciudad', function ($qciu) use ($search) {
                           $qciu->where('nombreCiudad', 'LIKE', "%{$search}%");
                       });
                })
                ->orWhereHas('escalafon', function ($qe) use ($search) {
                    $qe->where('numero_acto', 'LIKE', "%{$search}%")
                       ->orWhere('novedad', 'LIKE', "%{$search}%");
                });
            });
        }

        // Filtro por Ciudad / Municipio
        if (!empty($ciudad)) {
            $query->whereHas('cargo.despachoJudicial', function ($qd) use ($ciudad) {
                $qd->where('codCiudad', $ciudad);
            });
        }

        // Filtro por Especialidad
        if (!empty($especialidad)) {
            $query->whereHas('cargo.despachoJudicial', function ($qd) use ($especialidad) {
                $qd->where('especialidad', $especialidad);
            });
        }

        // Filtro por Despacho específico
        if (!empty($despacho)) {
            $query->whereHas('cargo', function ($qc) use ($despacho) {
                $qc->where('despacho_judicial_id', $despacho);
            });
        }

        // Filtro por Cargo específico (nombre de cargo o id)
        if (!empty($cargo)) {
            $query->whereHas('cargo', function ($qc) use ($cargo) {
                if (is_numeric($cargo)) {
                    $qc->where('id', $cargo)->orWhere('nombre_cargo', $cargo);
                } else {
                    $qc->where('nombre_cargo', $cargo);
                }
            });
        }

        // Filtro por Tipo de Vinculación (partición mutuamente excluyente: Propiedad + Provisionalidad + Vacante = Total)
        if ($tipo === 'propiedad') {
            $query->whereNotNull('persona_propietario_id')
                  ->whereNull('persona_provisional_id')
                  ->where(function ($q) {
                      $q->whereNull('estado_actual')
                        ->orWhereRaw('UPPER(estado_actual) NOT LIKE ?', ['%VACANTE%']);
                  });
        } elseif ($tipo === 'provisionalidad') {
            $query->whereNotNull('persona_provisional_id')
                  ->where(function ($q) {
                      $q->whereNull('estado_actual')
                        ->orWhereRaw('UPPER(estado_actual) NOT LIKE ?', ['%VACANTE%']);
                  });
        } elseif ($tipo === 'ambos') {
            $query->whereNotNull('persona_propietario_id')->whereNotNull('persona_provisional_id');
        } elseif ($tipo === 'vacante') {
            $query->where(function ($q) {
                $q->whereRaw('UPPER(estado_actual) LIKE ?', ['%VACANTE%'])
                  ->orWhere(function ($q2) {
                      $q2->whereNull('persona_propietario_id')
                         ->whereNull('persona_provisional_id');
                  });
            });
        }

        // Filtro por Estado
        if ($estado !== 'todos' && !empty($estado)) {
            $query->where('estado_actual', 'LIKE', "%{$estado}%");
        }

        // Estadísticas agregadas en una sola consulta SQL (mutuamente excluyentes: Total = Propiedad + Provisional + Vacantes)
        $stats = (clone $query)
            ->toBase()
            ->selectRaw(
                'COUNT(*) as total, '
                . 'SUM(CASE WHEN (estado_actual IS NOT NULL AND UPPER(estado_actual) LIKE ?) OR (persona_propietario_id IS NULL AND persona_provisional_id IS NULL) THEN 1 ELSE 0 END) as vacantes, '
                . 'SUM(CASE WHEN (estado_actual IS NULL OR UPPER(estado_actual) NOT LIKE ?) AND persona_provisional_id IS NOT NULL THEN 1 ELSE 0 END) as provisionales, '
                . 'SUM(CASE WHEN (estado_actual IS NULL OR UPPER(estado_actual) NOT LIKE ?) AND persona_provisional_id IS NULL AND persona_propietario_id IS NOT NULL THEN 1 ELSE 0 END) as propiedad',
                ['%VACANTE%', '%VACANTE%', '%VACANTE%']
            )
            ->first();

        $totalRegistros   = (int) ($stats->total ?? 0);
        $totalPropiedad   = (int) ($stats->propiedad ?? 0);
        $totalProvisional = (int) ($stats->provisionales ?? 0);
        $totalVacantes    = (int) ($stats->vacantes ?? 0);

        $registros = $query
            ->orderByRaw('CASE WHEN persona_propietario_id IS NOT NULL THEN 1 WHEN persona_provisional_id IS NOT NULL THEN 2 ELSE 3 END')
            ->orderBy('id', 'asc')
            ->paginate(25)
            ->withQueryString();

        // Datos para selects de filtro (Ciudad, Especialidad, Despacho, Cargo)
        $ciudades = collect();
        if (Schema::hasTable('ciudades')) {
            $ciudades = Ciudad::orderBy('nombreCiudad', 'asc')->get(['codigoCiudad', 'nombreCiudad']);
        }

        $especialidades = Despacho::whereNotNull('especialidad')
            ->where('especialidad', '!=', '')
            ->where('especialidad', '!=', '0')
            ->distinct()
            ->orderBy('especialidad', 'asc')
            ->pluck('especialidad');

        $despachos = Despacho::with('ciudad')
            ->orderBy('nombreDespacho', 'asc')
            ->get(['codigoDespacho', 'nombreDespacho', 'codCiudad', 'especialidad', 'circuito']);

        $cargos = Cargo::whereNotNull('nombre_cargo')
            ->where('nombre_cargo', '!=', '')
            ->select('nombre_cargo')
            ->distinct()
            ->orderBy('nombre_cargo', 'asc')
            ->pluck('nombre_cargo');

        return view('administrador.Escalafon.vista', compact(
            'registros',
            'ciudades',
            'especialidades',
            'despachos',
            'cargos',
            'search',
            'ciudad',
            'especialidad',
            'despacho',
            'cargo',
            'tipo',
            'estado',
            'totalRegistros',
            'totalPropiedad',
            'totalProvisional',
            'totalVacantes'
        ));
    }

    /**
     * Formulario de creación manual de registro de escalafón y empleado
     */
    public function create()
    {
        $despachos = Despacho::with('ciudad')->orderBy('nombreDespacho')->get(['codigoDespacho', 'nombreDespacho', 'circuito', 'districto', 'codCiudad', 'especialidad']);
        $cargosExistentes = Cargo::select('nombre_cargo')->distinct()->orderBy('nombre_cargo')->pluck('nombre_cargo');
        $empleados = Empleado::select('id', 'cedulaE', 'nameE', 'lastnameE')->orderBy('lastnameE')->get();

        return view('administrador.Escalafon.create', compact('despachos', 'cargosExistentes', 'empleados'));
    }

    /**
     * Almacenar un nuevo registro de escalafón creado manualmente
     */
    public function store(Request $request)
    {
        $request->validate([
            'codigo_despacho'  => 'required|string|exists:despachos,codigoDespacho',
            'nombre_cargo'     => 'required|string|max:255',
            'grado_cargo'      => 'nullable|string|max:50',
            'estado_actual'    => 'nullable|string|max:100',
            // Propietario (si aplica)
            'tipo_registro_prop' => 'nullable|in:existente,nuevo,ninguno',
            'propietario_id'     => 'nullable|required_if:tipo_registro_prop,existente|exists:empleados,id',
            'cedula_prop'        => 'nullable|required_if:tipo_registro_prop,nuevo|numeric',
            'nombres_prop'       => 'nullable|required_if:tipo_registro_prop,nuevo|string|max:255',
            'apellidos_prop'     => 'nullable|required_if:tipo_registro_prop,nuevo|string|max:255',
            // Provisional (si aplica)
            'tipo_registro_prov' => 'nullable|in:existente,nuevo,ninguno',
            'provisional_id'     => 'nullable|required_if:tipo_registro_prov,existente|exists:empleados,id',
            'cedula_prov'        => 'nullable|required_if:tipo_registro_prov,nuevo|numeric',
            'nombres_prov'       => 'nullable|required_if:tipo_registro_prov,nuevo|string|max:255',
            'apellidos_prov'     => 'nullable|required_if:tipo_registro_prov,nuevo|string|max:255',
            // Escalafón Acto
            'novedad_esc'        => 'nullable|string|max:255',
            'tipo_acto_esc'      => 'nullable|string|max:100',
            'no_esc'             => 'nullable|string|max:100',
            'fecha_esc'          => 'nullable|date',
            'entidad_esc'        => 'nullable|string|max:150',
            // Posesión
            'tipo_nombramiento'  => 'nullable|string|max:100',
            'no_acto_posesion'   => 'nullable|string|max:100',
            'fecha_posesion'     => 'nullable|date',
        ]);

        DB::beginTransaction();
        try {
            // 1. Cargo
            $cargo = Cargo::firstOrCreate(
                [
                    'despacho_judicial_id' => $request->codigo_despacho,
                    'nombre_cargo'         => trim($request->nombre_cargo),
                ],
                [
                    'codigo_cargo'         => $request->codigo_cargo ?: null,
                    'codigo_cargo_nomina'  => $request->codigo_cargo_nomina ?: null,
                    'grado'                => $request->grado_cargo ?: null,
                    'estado_actual'        => $request->estado_actual ?: 'ACTIVO',
                ]
            );

            // 2. Propietario
            $propietarioId = null;
            if ($request->tipo_registro_prop === 'existente' && !empty($request->propietario_id)) {
                $propietarioId = $request->propietario_id;
            } elseif ($request->tipo_registro_prop === 'nuevo' && !empty($request->cedula_prop)) {
                $empProp = Empleado::firstOrNew(['cedulaE' => $request->cedula_prop]);
                $empProp->nameE = trim($request->nombres_prop);
                $empProp->lastnameE = trim($request->apellidos_prop);
                $empProp->genero = $request->genero_prop ?: $empProp->genero;
                $empProp->clase_nombramiento = $request->tipo_nombramiento ?: 'PROPIEDAD';
                $empProp->cod_despacho = $request->codigo_despacho;
                $empProp->estado = 'A';
                $empProp->save();
                $propietarioId = $empProp->id;
            }

            // 3. Provisional
            $provisionalId = null;
            if ($request->tipo_registro_prov === 'existente' && !empty($request->provisional_id)) {
                $provisionalId = $request->provisional_id;
            } elseif ($request->tipo_registro_prov === 'nuevo' && !empty($request->cedula_prov)) {
                $empProv = Empleado::firstOrNew(['cedulaE' => $request->cedula_prov]);
                $empProv->nameE = trim($request->nombres_prov);
                $empProv->lastnameE = trim($request->apellidos_prov);
                $empProv->genero = $request->genero_prov ?: $empProv->genero;
                $empProv->clase_nombramiento = 'PROVISIONAL';
                $empProv->cod_despacho = $request->codigo_despacho;
                $empProv->estado = 'A';
                $empProv->save();
                $provisionalId = $empProv->id;
            }

            // 4. Escalafón Acto
            $escalafonId = null;
            if (!empty($request->novedad_esc) || !empty($request->no_esc) || !empty($request->fecha_esc)) {
                $esc = Escalafon::create([
                    'novedad'      => $request->novedad_esc,
                    'tipo_acto'    => $request->tipo_acto_esc ?: 'RESOLUCIÓN',
                    'numero_acto'  => $request->no_esc,
                    'fecha_acto'   => $request->fecha_esc,
                    'entidad'      => $request->entidad_esc ?: 'CONSEJO SECCIONAL DE LA JUDICATURA',
                    'convocatoria' => $request->convocatoria_esc,
                    'estado_actual'=> $request->estado_actual ?: 'ACTIVO',
                ]);
                $escalafonId = $esc->id;
            }

            // 5. Posesión
            $posesionId = null;
            if (!empty($request->tipo_nombramiento) || !empty($request->no_acto_posesion) || !empty($request->fecha_posesion)) {
                $pos = Posesion::create([
                    'tipo_nombramiento'         => $request->tipo_nombramiento ?: 'PROPIEDAD',
                    'tipo_acto_adtivo'          => $request->tipo_acto_posesion ?: 'RESOLUCIÓN',
                    'no_acto_adtivo'            => $request->no_acto_posesion,
                    'fecha_acto_administrativo' => $request->fecha_acto_posesion,
                    'fecha_posesion'            => $request->fecha_posesion,
                ]);
                $posesionId = $pos->id;
            }

            // 6. Licencia
            $licenciaId = null;
            if (!empty($request->no_resolucion_lic) || !empty($request->tiempo_lic)) {
                $lic = Licencia::create([
                    'no_resolucion' => $request->no_resolucion_lic,
                    'fecha'         => $request->fecha_lic,
                    'tiempo'        => $request->tiempo_lic,
                ]);
                $licenciaId = $lic->id;
            }

            // 7. Registro Principal
            $registro = EscalafonRegistro::create([
                'cargo_id'                   => $cargo->id,
                'persona_propietario_id'     => $propietarioId,
                'persona_provisional_id'     => $provisionalId,
                'escalafon_id'               => $escalafonId,
                'posesion_id'                => $posesionId,
                'licencia_id'                => $licenciaId,
                'fecha_posesion_provisional' => $request->fecha_posesion_prov,
                'act_csjvac'                 => $request->act_csjvac,
                'estado_actual'              => $request->estado_actual ?: 'ACTIVO',
                'reporte_lista'              => $request->reporte_lista,
                'observaciones'              => $request->observaciones,
                'comentarios'                => $request->comentarios,
                'estado'                     => 'activo',
            ]);

            DB::commit();

            return redirect()->route('despachos.index.escalafon')
                ->with('success', 'Registro de escalafón y funcionario creados exitosamente (ID: ' . $registro->id . ').');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Error al crear registro de escalafón: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Error al guardar: ' . $e->getMessage());
        }
    }

    /**
     * Formulario de edición de registro
     */
    public function edit($id)
    {
        $registro = EscalafonRegistro::with([
            'cargo.despachoJudicial',
            'propietario',
            'provisional',
            'escalafon',
            'posesion',
            'licencia',
            'notas',
            'observacionesRel',
        ])->findOrFail($id);

        $despachos = Despacho::with('ciudad')->orderBy('nombreDespacho')->get(['codigoDespacho', 'nombreDespacho', 'circuito', 'codCiudad', 'especialidad']);
        $cargos = Cargo::with('despachoJudicial')->orderBy('nombre_cargo')->get();
        $empleados = Empleado::orderBy('lastnameE')->get(['id', 'cedulaE', 'nameE', 'lastnameE']);
        $escalafones = Escalafon::orderByDesc('id')->get();

        return view('administrador.Escalafon.Edit', compact(
            'registro',
            'despachos',
            'cargos',
            'empleados',
            'escalafones'
        ));
    }

    /**
     * Actualización de registro
     */
    public function update(Request $request, $id)
    {
        $registro = EscalafonRegistro::with(['cargo', 'propietario', 'provisional', 'escalafon', 'posesion', 'licencia'])
            ->findOrFail($id);

        $request->validate([
            'nombre_cargo'       => 'required|string|max:255',
            'codigo_despacho'    => 'required|string|exists:despachos,codigoDespacho',
            'propietario_id'     => 'nullable|exists:empleados,id',
            'provisional_id'     => 'nullable|exists:empleados,id|different:propietario_id',
            'estado_actual'      => 'nullable|string|max:100',
        ], [
            'provisional_id.different' => 'El titular y el provisional no pueden ser la misma persona.',
        ]);

        DB::beginTransaction();
        try {
            // Actualizar Cargo
            if ($registro->cargo) {
                $registro->cargo->update([
                    'despacho_judicial_id' => $request->codigo_despacho,
                    'nombre_cargo'         => trim($request->nombre_cargo),
                    'grado'                => $request->grado_cargo,
                    'codigo_cargo'         => $request->codigo_cargo,
                    'codigo_cargo_nomina'  => $request->codigo_cargo_nomina,
                    'estado_actual'        => $request->estado_actual,
                ]);
            }

            // Actualizar Escalafón Acto
            if ($request->filled('novedad_esc') || $request->filled('no_esc')) {
                if ($registro->escalafon) {
                    $registro->escalafon->update([
                        'novedad'     => $request->novedad_esc,
                        'tipo_acto'   => $request->tipo_acto_esc,
                        'numero_acto' => $request->no_esc,
                        'fecha_acto'  => $request->fecha_esc,
                        'entidad'     => $request->entidad_esc,
                    ]);
                } else {
                    $esc = Escalafon::create([
                        'novedad'     => $request->novedad_esc,
                        'tipo_acto'   => $request->tipo_acto_esc,
                        'numero_acto' => $request->no_esc,
                        'fecha_acto'  => $request->fecha_esc,
                        'entidad'     => $request->entidad_esc,
                    ]);
                    $registro->escalafon_id = $esc->id;
                }
            }

            // Actualizar Posesión
            if ($request->filled('tipo_nombramiento') || $request->filled('fecha_posesion')) {
                if ($registro->posesion) {
                    $registro->posesion->update([
                        'tipo_nombramiento' => $request->tipo_nombramiento,
                        'no_acto_adtivo'    => $request->no_acto_posesion,
                        'fecha_posesion'    => $request->fecha_posesion,
                    ]);
                } else {
                    $pos = Posesion::create([
                        'tipo_nombramiento' => $request->tipo_nombramiento,
                        'no_acto_adtivo'    => $request->no_acto_posesion,
                        'fecha_posesion'    => $request->fecha_posesion,
                    ]);
                    $registro->posesion_id = $pos->id;
                }
            }

            // Actualizar Registro Principal
            $registro->update([
                'persona_propietario_id'     => $request->propietario_id ?: null,
                'persona_provisional_id'     => $request->provisional_id ?: null,
                'fecha_posesion_provisional' => $request->fecha_posesion_prov ?: null,
                'estado_actual'              => $request->estado_actual ?: $registro->estado_actual,
                'act_csjvac'                 => $request->act_csjvac ?: $registro->act_csjvac,
                'reporte_lista'              => $request->reporte_lista ?: $registro->reporte_lista,
                'observaciones'              => $request->observaciones,
                'comentarios'                => $request->comentarios,
            ]);

            DB::commit();

            return redirect()->route('despachos.index.escalafon')
                ->with('success', 'Registro #' . $registro->id . ' actualizado correctamente.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error al actualizar: ' . $e->getMessage());
        }
    }

    /**
     * Eliminar registro de escalafón
     */
    public function delete($id)
    {
        try {
            $registro = EscalafonRegistro::findOrFail($id);

            $backupService = app(\App\Services\EscalafonBackupService::class);
            $backupFile = $backupService->createBackup();

            DB::transaction(function () use ($registro) {
                $escalafonId = $registro->escalafon_id;
                $posesionId  = $registro->posesion_id;
                $licenciaId  = $registro->licencia_id;
                $cargoId     = $registro->cargo_id;

                $registro->notas()->delete();
                $registro->observacionesRel()->delete();
                $registro->delete();

                if ($escalafonId && !EscalafonRegistro::where('escalafon_id', $escalafonId)->exists()) {
                    Escalafon::where('id', $escalafonId)->delete();
                }
                if ($posesionId && !EscalafonRegistro::where('posesion_id', $posesionId)->exists()) {
                    Posesion::where('id', $posesionId)->delete();
                }
                if ($licenciaId && !EscalafonRegistro::where('licencia_id', $licenciaId)->exists()) {
                    Licencia::where('id', $licenciaId)->delete();
                }
                if ($cargoId && !EscalafonRegistro::where('cargo_id', $cargoId)->exists()) {
                    Cargo::where('id', $cargoId)->delete();
                }
            });

            return redirect()->route('despachos.index.escalafon')
                ->with('success', "Registro de escalafón y sus relaciones eliminados correctamente. Respaldo previo: {$backupFile}");
        } catch (\Throwable $e) {
            return back()->with('error', 'No se pudo eliminar el registro: ' . $e->getMessage());
        }
    }

    /**
     * Borra toda la información del módulo de escalafón (cargos, registros, actos,
     * posesiones, licencias, notas y observaciones), generando obligatoriamente
     * un respaldo completo previo para recuperación.
     */
    public function limpiarInformacion(Request $request)
    {
        $backupFile = null;

        try {
            $backupService = app(\App\Services\EscalafonBackupService::class);
            $backupFile = $backupService->createBackup();

            $tablesToClear = [
                'notas_escalafon',
                'observaciones_escalafon',
                'escalafon_registros',
                'licencias',
                'posesiones',
                'escalafon',
                'cargos',
            ];

            $driver = DB::getDriverName();
            if ($driver === 'mysql') {
                DB::statement('SET FOREIGN_KEY_CHECKS=0');
            } elseif ($driver === 'sqlite') {
                DB::statement('PRAGMA foreign_keys = OFF');
            }

            try {
                DB::transaction(function () use ($tablesToClear) {
                    foreach ($tablesToClear as $table) {
                        if (Schema::hasTable($table)) {
                            DB::table($table)->delete();
                        }
                    }
                });
            } finally {
                if ($driver === 'mysql') {
                    DB::statement('SET FOREIGN_KEY_CHECKS=1');
                } elseif ($driver === 'sqlite') {
                    DB::statement('PRAGMA foreign_keys = ON');
                }
            }

            return redirect()->route('despachos.index.escalafon')
                ->with('success', "Información de escalafón eliminada correctamente. Respaldo previo guardado en: {$backupFile}");
        } catch (\Throwable $e) {
            Log::error('Error al limpiar información de escalafón: ' . $e->getMessage(), [
                'backup_file' => $backupFile,
            ]);

            return back()->with('error', 'No se pudo eliminar la información de escalafón: ' . $e->getMessage());
        }
    }

    /**
     * Vista de importación de Excel
     */
    public function vistaImport()
    {
        return view('administrador.Escalafon.Index');
    }

    /**
     * Descargar plantilla Excel oficial
     */
    public function descargarPlantilla()
    {
        $path = public_path('plantillas/Formatop_escalafon.xlsx');
        if (!file_exists($path)) {
            abort(404, 'Plantilla no encontrada.');
        }
        return response()->download($path, 'Formato_Cargue_Escalafon.xlsx');
    }

    /**
     * Procesar importación de Excel con las 56 columnas
     */
    public function importar(Request $request)
    {
        $request->validate([
            'archivo' => 'required|mimes:xlsx,xls|max:20480',
        ], [
            'archivo.required' => 'Por favor seleccione un archivo Excel.',
            'archivo.mimes'    => 'El archivo debe tener formato .xlsx o .xls.',
            'archivo.max'      => 'El tamaño máximo permitido es 20 MB.',
        ]);

        $backupFile = null;

        try {
            set_time_limit(600);
            ini_set('memory_limit', '512M');

            // 1. Generar respaldo previo completo de las tablas antes de actualizar
            $backupService = app(\App\Services\EscalafonBackupService::class);
            $backupFile = $backupService->createBackup();

            // 2. Ejecutar importación dentro de una transacción atómica
            $import = new EscalafonImport();
            DB::transaction(function () use ($import, $request) {
                Excel::import($import, $request->file('archivo'));
            });

            $msg = "Importación procesada correctamente. ";
            $msg .= "Nuevos: {$import->rowsImported} | Actualizados: {$import->rowsUpdated}. ";
            if ($import->rowsSkippedNoCedula > 0) {
                $msg .= "Omitidos sin Cédula PROP: {$import->rowsSkippedNoCedula}. ";
            }
            if ($import->rowsErrors > 0) {
                $msg .= "Advertencias en {$import->rowsErrors} filas. ";
            }
            $msg .= "Respaldo previo generado: {$backupFile}";

            return redirect()->route('despachos.index.escalafon')->with('success', $msg);
        } catch (\Throwable $e) {
            Log::error('Error general importando escalafón: ' . $e->getMessage(), [
                'backup_file' => $backupFile,
            ]);

            if ($backupFile) {
                try {
                    app(\App\Services\EscalafonBackupService::class)->restoreBackup($backupFile);
                    $restoreNote = " Se restauró automáticamente el respaldo previo ({$backupFile}).";
                } catch (\Throwable $restoreEx) {
                    Log::critical('Error restaurando respaldo de escalafón: ' . $restoreEx->getMessage());
                    $restoreNote = " El respaldo previo permanece disponible en: {$backupFile}.";
                }
            } else {
                $restoreNote = '';
            }

            return back()->with('error', 'Error al procesar el archivo: ' . $e->getMessage() . $restoreNote);
        }
    }

    /**
     * Formulario de Consulta Pública / Administrador de Escalafón
     */
    public function form(Request $request)
    {
        $registros = null;
        $empleado  = null;
        $email     = null;

        if ($request->filled('cedula')) {
            $cedula = preg_replace('/[^0-9]/', '', (string)$request->cedula);
            $email  = trim((string)$request->email);

            $empleado = Empleado::where('cedulaE', $cedula)->first();

            // Buscar en escalafon_registros
            if ($empleado) {
                $registros = EscalafonRegistro::with([
                    'cargo.despachoJudicial',
                    'escalafon',
                    'posesion',
                    'licencia',
                    'propietario',
                    'provisional',
                    'notas',
                    'observacionesRel',
                ])
                ->where(function ($q) use ($empleado) {
                    $q->where('persona_propietario_id', $empleado->id)
                      ->orWhere('persona_provisional_id', $empleado->id);
                })
                ->orderByDesc('id')
                ->get();
            }

            // Fallback: Si no tiene registros en la tabla normalizada, buscar en las tablas históricas (si existen)
            if ((!$registros || $registros->isEmpty()) && !empty($cedula) && Schema::hasTable('escalafon_carrera')) {
                $carrera = DB::table('escalafon_carrera')->where('cedula_propiedad', $cedula)->first();
                $prov    = DB::table('escalafon_provisionalidad')->where('cedula_provisionalidad', $cedula)->first();

                if ($carrera || $prov) {
                    // Si el empleado no existía en empleados, crearlo
                    if (!$empleado) {
                        $nombre = $carrera ? trim($carrera->nombres_propiedad ?? '') : trim($prov->nombre_provisionalidad ?? '');
                        $apellido = $carrera ? trim($carrera->apellido_propiedad ?? '') : trim($prov->apellido_provisionalidad ?? '');
                        $genero = $carrera ? trim($carrera->genero_propiedad ?? '') : trim($prov->genero_provisionalidad ?? '');
                        $empleado = Empleado::create([
                            'cedulaE'            => $cedula,
                            'nameE'              => $nombre,
                            'lastnameE'          => $apellido,
                            'genero'             => $genero,
                            'clase_nombramiento' => $carrera ? 'PROPIEDAD' : 'PROVISIONAL',
                            'estado'             => 'A',
                        ]);
                    }

                    // Sincronizar bajo demanda este registro específico
                    $edId = $carrera ? $carrera->escalafon_despacho_id : $prov->escalafon_despacho_id;
                    $ed = DB::table('escalafon_despacho')->where('id', $edId)->first();

                    if ($ed) {
                        $cargo = Cargo::firstOrCreate(
                            [
                                'despacho_judicial_id' => $ed->codigo_despacho,
                                'nombre_cargo'         => $ed->cargo ?: 'SIN CARGO',
                            ],
                            [
                                'grado'         => $ed->grado,
                                'estado_actual' => $ed->estado_actual_corporacion,
                            ]
                        );

                        $reg = EscalafonRegistro::create([
                            'cargo_id'               => $cargo->id,
                            'persona_propietario_id' => $carrera ? $empleado->id : null,
                            'persona_provisional_id' => $prov ? $empleado->id : null,
                            'estado_actual'          => $ed->estado_actual_corporacion ?: 'ACTIVO',
                            'reporte_lista'          => $ed->lista,
                            'observaciones'          => $ed->Corporacion_observacion,
                            'estado'                 => 'activo',
                        ]);

                        $registros = EscalafonRegistro::with([
                            'cargo.despachoJudicial',
                            'escalafon',
                            'posesion',
                            'licencia',
                            'propietario',
                            'provisional',
                        ])->where('id', $reg->id)->get();
                    }
                }
            }

            if (!$empleado || ($registros && $registros->isEmpty())) {
                $registros = null;
                $empleado  = null;
            }
        }

        if (auth()->check() && (auth()->user()->rol == 1 || auth()->user()->administrador)) {
            return view('administrador.Escalafon.form', compact('registros', 'empleado', 'email'));
        }

        return view('usuario.Escalafon.CosnultaEscalafon', compact('registros', 'empleado', 'email'));
    }

    /**
     * Valida si el funcionario con la cédula indicada está nombrado en PROPIEDAD (Carrera Judicial).
     * Los funcionarios en provisionalidad NO tienen derecho a certificado de escalafón.
     */
    public function esFuncionarioEnPropiedad(string $cedula): bool
    {
        $cedula = preg_replace('/[^0-9]/', '', (string)$cedula);
        if (empty($cedula)) {
            return false;
        }

        $empleado = Empleado::where('cedulaE', $cedula)->first();

        if ($empleado) {
            // 1. Si está registrado como titular propietario en escalafon_registros
            $esPropietario = EscalafonRegistro::where('persona_propietario_id', $empleado->id)->exists();
            if ($esPropietario) {
                return true;
            }

            // 2. Si su clase de nombramiento es PROPIEDAD o CARRERA
            if (in_array(strtoupper(trim((string)$empleado->clase_nombramiento)), ['PROPIEDAD', 'CARRERA', 'EN PROPIEDAD'])) {
                return true;
            }
        }

        // 3. Si existe en la tabla histórica de carrera judicial (escalafon_carrera)
        if (Schema::hasTable('escalafon_carrera')) {
            $enCarrera = DB::table('escalafon_carrera')->where('cedula_propiedad', $cedula)->exists();
            if ($enCarrera) {
                return true;
            }
        }

        return false;
    }

    /**
     * Descarga del certificado firmada (validación de URL con firma temporal)
     * Restringida EXCLUSIVAMENTE a funcionarios en PROPIEDAD.
     */
    public function descargar(Request $request, $cedula)
    {
        $cedula = preg_replace('/[^0-9]/', '', (string)$cedula);

        if (!$this->esFuncionarioEnPropiedad($cedula)) {
            abort(403, 'El certificado de escalafón de carrera judicial solo se expide a funcionarios nombrados en PROPIEDAD. Los nombramientos en provisionalidad no generan certificado.');
        }

        $rutaPdf = $this->generarOObtenerPdf($cedula);

        if (!$rutaPdf || !file_exists($rutaPdf)) {
            abort(404, 'No se pudo generar o encontrar el certificado para la cédula ingresada.');
        }

        return response()->download($rutaPdf, "certificacion_{$cedula}.pdf");
    }

    /**
     * Descarga directa en el navegador desde el botón de consulta
     * Restringida EXCLUSIVAMENTE a funcionarios en PROPIEDAD.
     */
    public function descargarDirecto(Request $request, $cedula)
    {
        $cedula = preg_replace('/[^0-9]/', '', (string)$cedula);

        if (!$this->esFuncionarioEnPropiedad($cedula)) {
            return back()->with([
                'swal_error'       => 'El certificado de escalafón de carrera judicial solo se expide a funcionarios nombrados en PROPIEDAD. Los nombramientos en provisionalidad no generan certificación.',
                'correo_solicitud' => 'ssadmvalle@cendoj.ramajudicial.gov.co',
            ]);
        }

        $rutaPdf = $this->generarOObtenerPdf($cedula);

        if (!$rutaPdf || !file_exists($rutaPdf)) {
            return back()->with([
                'swal_error'       => 'No se encontró el certificado en el repositorio oficial de escalafón.',
                'correo_solicitud' => 'ssadmvalle@cendoj.ramajudicial.gov.co',
            ]);
        }

        return response()->download($rutaPdf, "certificacion_{$cedula}.pdf");
    }

    /**
     * Enviar Certificación de Escalafón por correo electrónico
     * Restringida EXCLUSIVAMENTE a funcionarios en PROPIEDAD.
     */
    public function EnviarCertificacion(Request $request, $cedula)
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email'    => 'Ingrese un correo electrónico válido.',
        ]);

        $cedula = preg_replace('/[^0-9]/', '', (string)$cedula);

        if (!$this->esFuncionarioEnPropiedad($cedula)) {
            return back()->with([
                'swal_error'       => 'El certificado de escalafón solo se expide a funcionarios nombrados en PROPIEDAD. Los cargos en provisionalidad no generan certificado.',
                'correo_solicitud' => 'ssadmvalle@cendoj.ramajudicial.gov.co',
            ]);
        }

        // Asegurar que el PDF existe (si no, generarlo dinámicamente)
        $rutaDocumento = $this->generarOObtenerPdf($cedula);

        if (!$rutaDocumento || !file_exists($rutaDocumento)) {
            return back()->with([
                'swal_error'       => 'No se pudo generar el documento. Por favor comuníquese al correo institucional para recibir asistencia.',
                'correo_solicitud' => 'ssadmvalle@cendoj.ramajudicial.gov.co',
            ]);
        }

        $empleado = Empleado::where('cedulaE', $cedula)->first();
        if (!$empleado) {
            return back()->with([
                'swal_error'       => 'La identificación no se encuentra registrada.',
                'correo_solicitud' => 'ssadmvalle@cendoj.ramajudicial.gov.co',
            ]);
        }

        try {
            // URL firmada por 72 horas
            $url = URL::temporarySignedRoute(
                'public.certificacion.escalafon.descargar',
                now()->addHours(72),
                ['cedula' => $cedula]
            );

            $data = [
                'empleado'       => $empleado->toArray(),
                'identificacion' => $cedula,
                'url_consulta'   => $url,
            ];

            $asunto = "Certificado de Escalafón - " . $cedula;
            $emailDestino = $request->email;

            Mail::send('emails/Certificaciones/CorreoEscalafon', $data, function ($mail) use ($emailDestino, $asunto) {
                $mail->from('informacion@disajcali.gov.co', 'SIRIS CALI - Rama Judicial');
                $mail->to($emailDestino);
                $mail->subject($asunto);
                $mail->priority(1);
            });

            return back()->with([
                'success'        => '¡Certificado enviado correctamente!',
                'correo_enviado' => $emailDestino,
            ]);
        } catch (\Throwable $e) {
            Log::error("Error enviando correo de escalafón: " . $e->getMessage());
            return back()->with('error', 'No se pudo enviar el correo: ' . $e->getMessage());
        }
    }

    /**
     * Helper privado: Obtiene el archivo PDF EXCLUSIVAMENTE desde la carpeta
     * public_html/Escalafon (Storage::disk('Escalafon')) y ÚNICAMENTE para
     * funcionarios nombrados en PROPIEDAD.
     */
    protected function generarOObtenerPdf(string $cedula): ?string
    {
        // Regla de negocio: La certificación solo se expide a funcionarios en PROPIEDAD
        if (!$this->esFuncionarioEnPropiedad($cedula)) {
            return null;
        }

        $fileName = $cedula . '.pdf';

        // Solo se descarga el certificado guardado dentro de public_html/Escalafon
        if (Storage::disk('Escalafon')->exists($fileName)) {
            return Storage::disk('Escalafon')->path($fileName);
        }

        return null;
    }
}

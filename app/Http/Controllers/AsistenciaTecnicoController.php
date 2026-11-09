<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AsistenciaTecnico;
use App\Models\AsistenciaIpAutorizada;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class AsistenciaTecnicoController extends Controller
{
	public function __construct(){
        $this->middleware('auth');
        $this->middleware('checarsesion');
        
        $this->middleware('tecnico');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        AsistenciaTecnico::checkTableSchema();
        AsistenciaIpAutorizada::checkTable();

        $user = auth()->user();
        $ip = $request->ip();

        // 1. Análisis de Rol, Permisos e IP en el Controlador
        $tipoRol = $user->tipo_rol ?? '';
        $userRol = (string)($user->rol ?? '');
        $userEmail = $user->email ?? '';

        $isValidIp = AsistenciaIpAutorizada::esIpValida($ip);
        $esAutorizadoPorRol = true;
        $puedeMarcar = true;

        // 2. Consultas a la base de datos
        $fechaMenos30Dias = Carbon::now()->subDays(15);

        $mi_asistencia = AsistenciaTecnico::where('user_id', $user->id)
            ->where('fecha_registro', '>=', $fechaMenos30Dias)
            ->orderBy('fecha_registro', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $asistenciaHoy = AsistenciaTecnico::where('user_id', $user->id)
            ->whereDate('fecha_registro', Carbon::today())
            ->first();

        $sedesTecnicos = AsistenciaTecnico::sedes();
        $validIps = AsistenciaIpAutorizada::getIpsActivas();

        return view('soporte.Asistencia', compact(
            'sedesTecnicos',
            'mi_asistencia',
            'ip',
            'asistenciaHoy',
            'validIps',
            'isValidIp',
            'puedeMarcar',
            'tipoRol',
            'esAutorizadoPorRol'
        ));
    }

    public function indexListado(Request $request)
    {
        AsistenciaTecnico::checkTableSchema();

        if (auth()->user()->email == "coordinador_av3@cendoj.ramajudicial.gov.co") {
            $listado = AsistenciaTecnico::with('usuario')
                ->whereIn('user_id', [134, 1959217])
                ->orderBy('fecha_registro', 'DESC')
                ->orderBy('hora_ingreso', 'DESC')
                ->get();
        } else {
            $listado = AsistenciaTecnico::with('usuario')
                ->orderBy('fecha_registro', 'DESC')
                ->orderBy('hora_ingreso', 'DESC')
                ->limit(350)
                ->get();
        }

        return view('soporte.ListadoAsistencia', compact('listado'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            $ip = $request->ip();
            $user = auth()->user();

            // 1. Detección de dispositivo móvil y coordenadas GPS
            $isMobile = $request->input('dispositivo') === 'MÓVIL' ||
                        preg_match('/(android|iphone|ipad|ipod|mobile)/i', $request->userAgent() ?? '');
            $dispositivo = $isMobile ? 'MÓVIL' : 'ESCRITORIO';

            // En dispositivos móviles es obligatorio capturar la ubicación GPS
            if ($isMobile && (!$request->filled('latitude') || !$request->filled('longitude'))) {
                return back()->with('error', 'En dispositivos móviles es obligatorio permitir y capturar la ubicación GPS para registrar la asistencia.')->withInput();
            }

            $sede = $request->input('sede');
            if (strtoupper((string)$sede) === 'OTRO') {
                $sede = $request->input('other_sede') ?: 'OTRO';
            }

            if (empty($sede)) {
                return back()->with('error', 'Por favor seleccione o ingrese una sede válida.')->withInput();
            }

            // 3. Validar si ya registró asistencia hoy antes de intentar registrar
            $today = Carbon::today();
            $asistenciaExistente = AsistenciaTecnico::where('user_id', $user->id)
                ->whereDate('fecha_registro', $today)
                ->first();

            if ($asistenciaExistente) {
                return back()->with('error', 'Ya has registrado la entrada el día de hoy a las ' . ($asistenciaExistente->hora_ingreso ?? ''));
            }

            $observaciones = trim((string)($request->observaciones ?? ''));
            $gpsAccuracy = trim((string)($request->gps_accuracy ?? ''));

            if ($gpsAccuracy !== '' && stripos($observaciones, $gpsAccuracy) === false) {
                $observaciones = trim("[GPS: {$gpsAccuracy}] " . $observaciones);
            }

            if ($isMobile && stripos($observaciones, '[Móvil]') === false) {
                $observaciones = trim("[Móvil] " . $observaciones);
            }

            $latitude = $request->filled('latitude') ? number_format((float)$request->latitude, 7, '.', '') : null;
            $longitude = $request->filled('longitude') ? number_format((float)$request->longitude, 7, '.', '') : null;

            $createData = [
                'user_id' => $user->id,
                'fecha_registro' => $today,
                'sede' => strtoupper($sede),
                'hora_ingreso' => Carbon::now()->toTimeString(),
                'ip_ingreso' => $ip,
                'observaciones' => strtoupper($observaciones),
                'latitude' => $latitude,
                'longitude' => $longitude,
            ];

            try {
                if (\Illuminate\Support\Facades\Schema::hasColumn('asistencia_tecnicos', 'dispositivo')) {
                    $createData['dispositivo'] = $dispositivo;
                }
                AsistenciaTecnico::create($createData);
            } catch (\Throwable $ex) {
                unset($createData['dispositivo']);
                AsistenciaTecnico::create($createData);
            }

            return back()->with('success', "¡Entrada registrada exitosamente a las " . Carbon::now()->format('h:i:s A') . " ({$dispositivo})!");
        } catch (\Throwable $e) {
            return back()->with('error', "Se presentó un error al registrar la entrada: " . $e->getMessage())->withInput();
        }
    }

    /**
     * Store salida in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function storeSalida(Request $request)
    {
        try {
            $ip = $request->ip();
            $user = auth()->user();

            // 1. Detección de dispositivo móvil
            $isMobile = $request->input('dispositivo') === 'MÓVIL' ||
                        preg_match('/(android|iphone|ipad|ipod|mobile)/i', $request->userAgent() ?? '');
            $dispositivo = $isMobile ? 'MÓVIL' : 'ESCRITORIO';

            if ($isMobile && (!$request->filled('latitude') || !$request->filled('longitude'))) {
                return back()->with('error', 'En dispositivos móviles es obligatorio permitir la ubicación GPS para registrar la salida.');
            }

            $today = Carbon::today();
            $asistencia = AsistenciaTecnico::where('user_id', $user->id)
                ->whereDate('fecha_registro', $today)
                ->first();

            if (!$asistencia) {
                return back()->with('error', 'No has registrado la entrada el día de hoy.');
            }

            if ($asistencia->hora_salida) {
                return back()->with('error', 'Ya has registrado la salida el día de hoy.');
            }

            $updateData = [
                'hora_salida' => Carbon::now()->toTimeString(),
                'ip_salida' => $ip,
            ];

            if ($request->filled('latitude')) {
                $updateData['latitude'] = number_format((float)$request->latitude, 7, '.', '');
                $updateData['longitude'] = number_format((float)$request->longitude, 7, '.', '');
            }

            $gpsAccuracy = trim((string)($request->gps_accuracy ?? ''));
            if ($gpsAccuracy !== '') {
                $obsActual = (string)($asistencia->observaciones ?? '');
                if (stripos($obsActual, $gpsAccuracy) === false) {
                    $updateData['observaciones'] = trim($obsActual . " [Salida GPS: {$gpsAccuracy}]");
                }
            }

            try {
                if (\Illuminate\Support\Facades\Schema::hasColumn('asistencia_tecnicos', 'dispositivo')) {
                    $updateData['dispositivo'] = $dispositivo;
                }
                $asistencia->update($updateData);
            } catch (\Throwable $ex) {
                unset($updateData['dispositivo']);
                $asistencia->update($updateData);
            }

            return back()->with('success', "¡Salida registrada exitosamente a las " . Carbon::now()->format('h:i:s A') . " ({$dispositivo})!");
        } catch (\Throwable $e) {
            return back()->with('error', "Se presentó un error al registrar la salida: " . $e->getMessage());
        }
    }

    /**
     * Muestra la lista de IPs autorizadas (para tecnicosoporte@disajcali.gov.co, coordinadores y admin)
     */
    public function indexIps(Request $request)
    {
        $user = auth()->user();
        if ($user->email !== 'tecnicosoporte@disajcali.gov.co' && $user->tipo_rol !== 'COORDINADOR' && (string)$user->rol !== '1') {
            return redirect('tecnico/soporte/asistencia')->with('error', 'No tiene permisos para administrar las IPs autorizadas.');
        }

        AsistenciaIpAutorizada::checkTable();
        $ips = AsistenciaIpAutorizada::orderBy('activo', 'desc')->orderBy('id', 'desc')->get();
        $currentIp = $request->ip();

        return view('soporte.IpsAsistencia', compact('ips', 'currentIp'));
    }

    /**
     * Guarda un nuevo prefijo IP autorizado
     */
    public function storeIp(Request $request)
    {
        $user = auth()->user();
        if ($user->email !== 'tecnicosoporte@disajcali.gov.co' && $user->tipo_rol !== 'COORDINADOR' && (string)$user->rol !== '1') {
            return redirect('tecnico/soporte/asistencia')->with('error', 'No tiene permisos para realizar esta acción.');
        }

        $request->validate([
            'ip_prefijo' => 'required|string|max:50',
            'descripcion' => 'nullable|string|max:255',
        ]);

        $prefijo = trim($request->ip_prefijo);
        if (substr_count($prefijo, '.') == 2 && substr($prefijo, -1) !== '.') {
            $prefijo .= '.';
        }

        AsistenciaIpAutorizada::checkTable();

        AsistenciaIpAutorizada::updateOrCreate(
            ['ip_prefijo' => $prefijo],
            [
                'descripcion' => $request->descripcion ?: 'Sede / Red Judicial',
                'activo' => 1,
                'creado_por' => $user->email,
            ]
        );

        return back()->with('success', "Prefijo IP [{$prefijo}] registrado/actualizado exitosamente.");
    }

    /**
     * Activa o desactiva un prefijo IP
     */
    public function toggleIp($id)
    {
        $user = auth()->user();
        if ($user->email !== 'tecnicosoporte@disajcali.gov.co' && $user->tipo_rol !== 'COORDINADOR' && (string)$user->rol !== '1') {
            return redirect('tecnico/soporte/asistencia')->with('error', 'No tiene permisos.');
        }

        $ipItem = AsistenciaIpAutorizada::findOrFail($id);
        $ipItem->activo = !$ipItem->activo;
        $ipItem->save();

        $estado = $ipItem->activo ? 'activado' : 'desactivado';
        return back()->with('success', "Prefijo IP [{$ipItem->ip_prefijo}] {$estado} correctamente.");
    }

    /**
     * Elimina un prefijo IP
     */
    public function destroyIp($id)
    {
        $user = auth()->user();
        if ($user->email !== 'tecnicosoporte@disajcali.gov.co' && $user->tipo_rol !== 'COORDINADOR' && (string)$user->rol !== '1') {
            return redirect('tecnico/soporte/asistencia')->with('error', 'No tiene permisos.');
        }

        $ipItem = AsistenciaIpAutorizada::findOrFail($id);
        $prefijo = $ipItem->ip_prefijo;
        $ipItem->delete();

        return back()->with('success', "Prefijo IP [{$prefijo}] eliminado de las redes autorizadas.");
    }

    public function show(AsistenciaTecnico $asistenciaTecnico) {}
    public function edit(AsistenciaTecnico $asistenciaTecnico) {}
    public function update(Request $request, AsistenciaTecnico $asistenciaTecnico) {}
    public function destroy(AsistenciaTecnico $asistenciaTecnico) {}
}

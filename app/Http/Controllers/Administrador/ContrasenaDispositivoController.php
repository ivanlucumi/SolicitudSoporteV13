<?php

namespace App\Http\Controllers\Administrador;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContrasenaDispositivoCreateRequest;
use App\Http\Requests\ContrasenaDispositivoUpdateRequest;
use App\Models\Ciudad;
use App\Models\ContrasenaDispositivo;
use App\Models\Edificio;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ContrasenaDispositivoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('checarsesion');
        $this->middleware('administrador');
    }

    /**
     * Muestra el listado de contraseñas de dispositivos con filtros.
     */
    public function index(Request $request): View
    {
        $query = ContrasenaDispositivo::with('usuario');

        if ($request->filled('ciudad')) {
            $query->where('ciudad', $request->ciudad);
        }

        if ($request->filled('edificio')) {
            $query->where('edificio', $request->edificio);
        }

        if ($request->filled('tipo_dispositivo')) {
            $query->where('tipo_dispositivo', $request->tipo_dispositivo);
        }

        if ($request->filled('buscar')) {
            $buscar = mb_strtoupper(trim($request->buscar), 'UTF-8');
            $query->where(function ($q) use ($buscar) {
                $q->where('dispositivo', 'like', "%{$buscar}%")
                    ->orWhere('tipo_dispositivo', 'like', "%{$buscar}%")
                    ->orWhere('ip', 'like', "%{$buscar}%")
                    ->orWhere('piso', 'like', "%{$buscar}%")
                    ->orWhere('ciudad', 'like', "%{$buscar}%")
                    ->orWhere('edificio', 'like', "%{$buscar}%")
                    ->orWhere('observaciones', 'like', "%{$buscar}%");
            });
        }

        $registros = $query->orderBy('ciudad')
            ->orderBy('edificio')
            ->orderBy('piso')
            ->orderBy('tipo_dispositivo')
            ->orderBy('dispositivo')
            ->paginate(25)
            ->withQueryString();

        $ciudades = Ciudad::orderBy('nombreCiudad')->get();
        $edificios = Edificio::orderBy('nombre_edificio')->get();

        // Tipos de dispositivos estándar y registrados en DB
        $tiposBase = ['SWICHE', 'SERVIDOR', 'CCTV', 'APLICACION', 'OTRO'];
        $tiposDb = ContrasenaDispositivo::whereNotNull('tipo_dispositivo')
            ->distinct()
            ->pluck('tipo_dispositivo')
            ->toArray();
        $tiposDispositivos = array_values(array_unique(array_merge($tiposBase, $tiposDb)));

        return view('administrador.contrasenas_dispositivos.index', compact('registros', 'ciudades', 'edificios', 'tiposDispositivos'));
    }

    /**
     * Muestra el formulario para registrar una nueva contraseña de dispositivo.
     */
    public function create(): View
    {
        $ciudades = Ciudad::orderBy('nombreCiudad')->get();
        $edificios = Edificio::orderBy('nombre_edificio')->get();

        $tiposBase = ['SWICHE', 'SERVIDOR', 'CCTV', 'APLICACION', 'OTRO'];
        $tiposDb = ContrasenaDispositivo::whereNotNull('tipo_dispositivo')
            ->distinct()
            ->pluck('tipo_dispositivo')
            ->toArray();
        $tiposDispositivos = array_values(array_unique(array_merge($tiposBase, $tiposDb)));

        return view('administrador.contrasenas_dispositivos.create', compact('ciudades', 'edificios', 'tiposDispositivos'));
    }

    /**
     * Guarda la contraseña encriptada, el tipo de dispositivo y la foto opcional en el Filesystem.
     * Todo texto se almacena en MAYÚSCULAS.
     */
    public function store(ContrasenaDispositivoCreateRequest $request): RedirectResponse
    {
        $datos = $request->validated();
        $datos['user_id'] = auth()->id();

        // Convertir todo texto a MAYÚSCULAS
        $datos['ciudad']           = mb_strtoupper(trim($datos['ciudad']), 'UTF-8');
        $datos['edificio']         = mb_strtoupper(trim($datos['edificio']), 'UTF-8');
        $datos['piso']             = mb_strtoupper(trim($datos['piso']), 'UTF-8');
        $datos['tipo_dispositivo'] = mb_strtoupper(trim($datos['tipo_dispositivo']), 'UTF-8');
        $datos['dispositivo']      = mb_strtoupper(trim($datos['dispositivo']), 'UTF-8');
        if (!empty($datos['observaciones'])) {
            $datos['observaciones'] = mb_strtoupper(trim($datos['observaciones']), 'UTF-8');
        }
        if (!empty($datos['ip'])) {
            $datos['ip'] = trim($datos['ip']);
        }

        // Subir foto mediante Filesystem si se adjuntó
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $nombreFoto = 'disp_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            Storage::disk('dispositivos')->put($nombreFoto, file_get_contents($file));
            $datos['foto'] = $nombreFoto;
        }

        ContrasenaDispositivo::create($datos);

        Session::flash('message', 'LA CONTRASEÑA Y LOS DATOS DEL DISPOSITIVO SE REGISTRARON EXITOSAMENTE.');

        return redirect()->route('contrasenas_dispositivos.index');
    }

    /**
     * Muestra el formulario de edición de un registro.
     */
    public function edit(int $id): View
    {
        $registro = ContrasenaDispositivo::findOrFail($id);
        $ciudades = Ciudad::orderBy('nombreCiudad')->get();
        $edificios = Edificio::orderBy('nombre_edificio')->get();

        $tiposBase = ['SWICHE', 'SERVIDOR', 'CCTV', 'APLICACION', 'OTRO'];
        $tiposDb = ContrasenaDispositivo::whereNotNull('tipo_dispositivo')
            ->distinct()
            ->pluck('tipo_dispositivo')
            ->toArray();
        $tiposDispositivos = array_values(array_unique(array_merge($tiposBase, $tiposDb)));

        return view('administrador.contrasenas_dispositivos.edit', compact('registro', 'ciudades', 'edificios', 'tiposDispositivos'));
    }

    /**
     * Actualiza la información del dispositivo en MAYÚSCULAS.
     */
    public function update(ContrasenaDispositivoUpdateRequest $request, int $id): RedirectResponse
    {
        $registro = ContrasenaDispositivo::findOrFail($id);
        $datos = $request->validated();

        if (empty($datos['password'])) {
            unset($datos['password']);
        }

        $datos['user_id'] = auth()->id();

        // Convertir todo texto a MAYÚSCULAS
        $datos['ciudad']           = mb_strtoupper(trim($datos['ciudad']), 'UTF-8');
        $datos['edificio']         = mb_strtoupper(trim($datos['edificio']), 'UTF-8');
        $datos['piso']             = mb_strtoupper(trim($datos['piso']), 'UTF-8');
        $datos['tipo_dispositivo'] = mb_strtoupper(trim($datos['tipo_dispositivo']), 'UTF-8');
        $datos['dispositivo']      = mb_strtoupper(trim($datos['dispositivo']), 'UTF-8');
        if (!empty($datos['observaciones'])) {
            $datos['observaciones'] = mb_strtoupper(trim($datos['observaciones']), 'UTF-8');
        }
        if (!empty($datos['ip'])) {
            $datos['ip'] = trim($datos['ip']);
        }

        // Eliminar foto si el usuario marcó la casilla de eliminar
        if ($request->boolean('eliminar_foto') && $registro->foto) {
            if (Storage::disk('dispositivos')->exists($registro->foto)) {
                Storage::disk('dispositivos')->delete($registro->foto);
            }
            $datos['foto'] = null;
        }

        // Subir nueva foto si se cargó un archivo
        if ($request->hasFile('foto')) {
            // Eliminar foto anterior si existía
            if ($registro->foto && Storage::disk('dispositivos')->exists($registro->foto)) {
                Storage::disk('dispositivos')->delete($registro->foto);
            }

            $file = $request->file('foto');
            $nombreFoto = 'disp_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            Storage::disk('dispositivos')->put($nombreFoto, file_get_contents($file));
            $datos['foto'] = $nombreFoto;
        }

        $registro->update($datos);

        Session::flash('message', 'EL REGISTRO DEL DISPOSITIVO FUE ACTUALIZADO EXITOSAMENTE.');

        return redirect()->route('contrasenas_dispositivos.index');
    }

    /**
     * Elimina el registro del dispositivo y su foto asociada del Filesystem.
     */
    public function destroy(int $id): RedirectResponse
    {
        $registro = ContrasenaDispositivo::findOrFail($id);

        if ($registro->foto && Storage::disk('dispositivos')->exists($registro->foto)) {
            Storage::disk('dispositivos')->delete($registro->foto);
        }

        $registro->delete();

        Session::flash('message', 'REGISTRO DE DISPOSITIVO ELIMINADO CORRECTAMENTE.');

        return redirect()->route('contrasenas_dispositivos.index');
    }

    /**
     * Maneja accesos GET directos o degradaciones de redirección sobre /revelar
     * sin exponer contraseñas ni arrojar MethodNotAllowedHttpException (405).
     */
    public function revelarGet(Request $request, int $id): RedirectResponse|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'MÉTODO NO PERMITIDO. UTILICE LA VERIFICACIÓN MEDIANTE POST PARA REVELAR LA CONTRASEÑA.',
            ], 405);
        }

        $referer = (string) $request->headers->get('referer', '');
        $desdeEdicion = str_contains($referer, "/contrasenas-dispositivos/{$id}/edit");
        $targetRoute = ($desdeEdicion && ContrasenaDispositivo::whereKey($id)->exists())
            ? route('contrasenas_dispositivos.edit', $id, false)
            : route('contrasenas_dispositivos.index', [], false);

        return redirect($targetRoute)->with(
            'warning',
            'POR SEGURIDAD, PARA VISUALIZAR LA CONTRASEÑA HAGA CLIC EN EL BOTÓN DE VER CONTRASEÑA Y CONFIRME SU CLAVE DE INICIO DE SESIÓN.'
        );
    }

    /**
     * Desencripta y revela la contraseña tras validar la contraseña actual del usuario autenticado.
     */
    public function revelar(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'login_password' => ['required', 'string'],
        ], [
            'login_password.required' => 'DEBE INGRESAR SU CONTRASEÑA DE INICIO DE SESIÓN.',
        ]);

        $usuario = auth()->user();
        $loginPassword = (string) $request->input('login_password', '');

        // Validar contraseña soportando hashes de Laravel 8.5, Laravel 13 y formatos heredados
        $passwordValida = $usuario && method_exists($usuario, 'checkPassword')
            ? $usuario->checkPassword($loginPassword)
            : ($usuario && Hash::check($loginPassword, (string) $usuario->password));

        if (! $passwordValida) {
            return response()->json([
                'success' => false,
                'message' => 'CONTRASEÑA DE INICIO DE SESIÓN INCORRECTA.',
            ], 422);
        }

        $registro = ContrasenaDispositivo::findOrFail($id);

        return response()->json([
            'success'          => true,
            'password'         => $registro->password, // Descifrado automático por el cast 'encrypted'
            'tipo_dispositivo' => mb_strtoupper($registro->tipo_dispositivo ?? 'OTRO', 'UTF-8'),
            'dispositivo'      => mb_strtoupper($registro->dispositivo, 'UTF-8'),
            'ip'               => $registro->ip ?? 'SIN IP',
            'ciudad'           => mb_strtoupper($registro->ciudad, 'UTF-8'),
            'edificio'         => mb_strtoupper($registro->edificio, 'UTF-8'),
            'piso'             => mb_strtoupper($registro->piso, 'UTF-8'),
            'foto_url'         => $registro->foto_url,
        ]);
    }
}

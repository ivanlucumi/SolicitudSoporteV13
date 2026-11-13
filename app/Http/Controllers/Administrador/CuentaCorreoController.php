<?php

namespace App\Http\Controllers\Administrador;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCuentaCorreoRequest;
use App\Http\Requests\UpdateCuentaCorreoRequest;
use App\Models\CuentaCorreo;
use App\Services\Mail\MultiAccountMailService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CuentaCorreoController extends Controller
{
    public function __construct(
        private readonly MultiAccountMailService $mailService
    ) {
        $this->middleware('auth');
        $this->middleware('checarsesion');
        $this->middleware('administrador');
    }

    public function index(): View
    {
        $cuentas = CuentaCorreo::ordenPrioridad()->get();
        $cuentaPrincipal = $cuentas->firstWhere('es_principal', true)
            ?? $cuentas->firstWhere('activo', true);
        $cuentasRespaldo = $cuentas->where('activo', true)
            ->where('es_respaldo', true)
            ->reject(fn (CuentaCorreo $c) => $cuentaPrincipal && $c->id === $cuentaPrincipal->id)
            ->values();
        $catalogoProveedores = CuentaCorreo::proveedoresCatalogo();

        return view('administrador.cuentas_correo.index', compact(
            'cuentas',
            'cuentaPrincipal',
            'cuentasRespaldo',
            'catalogoProveedores'
        ));
    }

    public function create(): View
    {
        $cuenta = new CuentaCorreo([
            'proveedor' => CuentaCorreo::PROVEEDOR_HOSTING,
            'host' => 'mail.disajcali.gov.co',
            'port' => 465,
            'encryption' => 'ssl',
            'from_name' => config('mail.from.name', 'SIRISCALI'),
            'forzar_remitente' => true,
            'activo' => true,
            'es_respaldo' => true,
            'prioridad' => 20,
        ]);
        $catalogoProveedores = CuentaCorreo::proveedoresCatalogo();

        return view('administrador.cuentas_correo.create', compact('cuenta', 'catalogoProveedores'));
    }

    public function store(StoreCuentaCorreoRequest $request): RedirectResponse
    {
        $datos = $request->validated();
        $datos['user_id'] = auth()->id();

        DB::transaction(function () use (&$datos) {
            if (! empty($datos['es_principal'])) {
                CuentaCorreo::where('es_principal', true)->update(['es_principal' => false]);
                $datos['activo'] = true;
            } elseif (! CuentaCorreo::where('es_principal', true)->exists()) {
                $datos['es_principal'] = true;
                $datos['activo'] = true;
            }

            CuentaCorreo::create($datos);
        });

        CuentaCorreo::limpiarCache();
        $this->mailService->syncConfiguredMailers(true);

        return redirect()->route('admin.cuentas_correo.index')
            ->with('message', 'Cuenta de correo registrada y sincronizada correctamente.');
    }

    public function edit(int $id): View
    {
        $cuenta = CuentaCorreo::findOrFail($id);
        $catalogoProveedores = CuentaCorreo::proveedoresCatalogo();

        return view('administrador.cuentas_correo.edit', compact('cuenta', 'catalogoProveedores'));
    }

    public function update(UpdateCuentaCorreoRequest $request, int $id): RedirectResponse
    {
        $cuenta = CuentaCorreo::findOrFail($id);
        $datos = $request->validated();
        $datos['user_id'] = auth()->id();

        if (! $request->filled('password')) {
            unset($datos['password']);
        }
        if (! $request->filled('aws_secret_key')) {
            unset($datos['aws_secret_key']);
        }

        DB::transaction(function () use ($cuenta, &$datos) {
            if (! empty($datos['es_principal'])) {
                CuentaCorreo::where('id', '!=', $cuenta->id)
                    ->where('es_principal', true)
                    ->update(['es_principal' => false]);
                $datos['activo'] = true;
            }

            $cuenta->update($datos);
        });

        CuentaCorreo::limpiarCache();
        $this->mailService->syncConfiguredMailers(true);

        return redirect()->route('admin.cuentas_correo.index')
            ->with('message', "Cuenta \"{$cuenta->nombre}\" actualizada correctamente.");
    }

    public function setPrincipal(int $id): RedirectResponse
    {
        $cuenta = CuentaCorreo::findOrFail($id);
        $cuenta->marcarComoPrincipal();
        $this->mailService->syncConfiguredMailers(true);

        return redirect()->route('admin.cuentas_correo.index')
            ->with('message', "El canal principal de envío ahora es \"{$cuenta->nombre}\" ({$cuenta->from_address}).");
    }

    public function toggleActivo(int $id): RedirectResponse
    {
        $cuenta = CuentaCorreo::findOrFail($id);

        DB::transaction(function () use ($cuenta) {
            $nuevoEstado = ! $cuenta->activo;
            $cuenta->activo = $nuevoEstado;

            if (! $nuevoEstado && $cuenta->es_principal) {
                $cuenta->es_principal = false;
                $reemplazo = CuentaCorreo::where('id', '!=', $cuenta->id)
                    ->where('activo', true)
                    ->ordenPrioridad()
                    ->first();

                if ($reemplazo) {
                    $reemplazo->es_principal = true;
                    $reemplazo->save();
                }
            }

            $cuenta->save();
        });

        CuentaCorreo::limpiarCache();
        $this->mailService->syncConfiguredMailers(true);

        $estadoTexto = $cuenta->fresh()->activo ? 'activada' : 'desactivada';

        return redirect()->route('admin.cuentas_correo.index')
            ->with('message', "Cuenta \"{$cuenta->nombre}\" {$estadoTexto} correctamente.");
    }

    public function probarConexion(int $id): JsonResponse
    {
        $cuenta = CuentaCorreo::findOrFail($id);
        $resultado = $this->mailService->testSmtpHandshake($cuenta->aConfiguracionMailer());

        $cuenta->forceFill([
            'ultima_prueba_ok' => $resultado['ok'],
            'ultima_prueba_at' => now(),
            'ultima_prueba_mensaje' => $resultado['message'],
        ])->saveQuietly();

        return response()->json($resultado, $resultado['ok'] ? 200 : 422);
    }

    public function enviarPrueba(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $request->validate([
            'email_destino' => ['required', 'email', 'max:190'],
        ], [
            'email_destino.required' => 'Debe indicar un correo de destino para la prueba.',
            'email_destino.email' => 'El correo de destino no tiene un formato válido.',
        ]);

        $cuenta = CuentaCorreo::findOrFail($id);
        $resultado = $this->mailService->sendTestEmail($cuenta, trim((string) $request->input('email_destino')));

        if ($request->expectsJson()) {
            return response()->json($resultado, $resultado['ok'] ? 200 : 422);
        }

        return redirect()->route('admin.cuentas_correo.index')
            ->with($resultado['ok'] ? 'message' : 'error_mail', $resultado['message']);
    }

    public function sincronizarEntorno(): RedirectResponse
    {
        $resumen = $this->mailService->importarCuentasDesdeConfig(false);

        return redirect()->route('admin.cuentas_correo.index')
            ->with('message', "Sincronización completada: {$resumen['creadas']} cuenta(s) importadas desde la configuración del servidor.");
    }

    public function destroy(int $id): RedirectResponse
    {
        $cuenta = CuentaCorreo::findOrFail($id);
        $nombre = $cuenta->nombre;

        DB::transaction(function () use ($cuenta) {
            $eraPrincipal = $cuenta->es_principal;
            $cuenta->delete();

            if ($eraPrincipal) {
                $reemplazo = CuentaCorreo::where('activo', true)->ordenPrioridad()->first();
                if ($reemplazo) {
                    $reemplazo->es_principal = true;
                    $reemplazo->save();
                }
            }
        });

        CuentaCorreo::limpiarCache();
        $this->mailService->syncConfiguredMailers(true);

        return redirect()->route('admin.cuentas_correo.index')
            ->with('message', "Cuenta \"{$nombre}\" eliminada correctamente.");
    }
}


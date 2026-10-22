<?php

namespace App\Imports;

use App\Models\EncuestaSiniestro;
use App\Models\EncuestaSiniestroElemento;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class EncuestaSiniestroImport implements ToCollection, WithHeadingRow
{
    public int $totalSiniestrosCreados = 0;
    public int $totalElementosCreados = 0;
    public int $totalFilasProcesadas = 0;
    public int $totalFilasOmitidas = 0;
    public array $siniestrosCreados = [];
    public array $errores = [];

    protected int $ultimoConsecutivoNumero = 0;
    protected string $prefijoHoy = '';

    public function __construct()
    {
        $fecha = now()->format('Ymd');
        $this->prefijoHoy = "SIN-{$fecha}-";

        // Obtener el último consecutivo actual en base de datos para incrementar correlativamente
        $ultimo = EncuestaSiniestro::where('consecutivo', 'LIKE', "{$this->prefijoHoy}%")
            ->orderByDesc('id')
            ->first();

        if ($ultimo) {
            $partes = explode('-', $ultimo->consecutivo);
            $this->ultimoConsecutivoNumero = (int) end($partes);
        } else {
            $this->ultimoConsecutivoNumero = 0;
        }
    }

    public function collection(Collection $rows)
    {
        if ($rows->isEmpty()) {
            $this->errores[] = 'El archivo Excel está vacío o no contiene filas de datos.';
            return;
        }

        // Agrupar filas para relacionar múltiples elementos con una misma cabecera de siniestro
        $grupos = [];

        foreach ($rows as $index => $row) {
            $this->totalFilasProcesadas++;
            $filaNum = $index + 2; // +2 por la cabecera en fila 1 y base 0

            // Normalizar claves de la fila
            $data = $this->normalizarFila($row);

            $despachoCodigo = $this->getVal($data, ['codigo_despacho', 'despacho_codigo', 'cod_despacho', 'codigo']);
            $despachoNombre = $this->getVal($data, ['nombre_despacho', 'despacho_nombre', 'despacho', 'juzgado']);
            $tipoElemento   = $this->getVal($data, ['tipo_elemento', 'tipo', 'tipo_de_equipo', 'elemento_tipo']);
            $nombreElemento = $this->getVal($data, ['nombre_elemento', 'elemento', 'descripcion_elemento']);
            $placa          = $this->getVal($data, ['placa', 'placa_inventario']);
            $serial         = $this->getVal($data, ['serial', 'serie']);

            // Si toda la fila está vacía o no tiene identificación de despacho ni de elemento, omitir
            if (empty($despachoCodigo) && empty($despachoNombre) && empty($tipoElemento) && empty($nombreElemento) && empty($placa) && empty($serial)) {
                $this->totalFilasOmitidas++;
                continue;
            }

            // Identificar clave de agrupación
            $grupoSiniestro = $this->getVal($data, ['grupo_siniestro', 'grupo', 'id_caso', 'caso', 'numero_reporte']);

            if (!empty($grupoSiniestro)) {
                $groupKey = 'G_' . trim((string)$grupoSiniestro);
            } elseif (!empty($despachoCodigo)) {
                $fechaKey = $this->parseFecha($this->getVal($data, ['fecha_siniestro', 'fecha'])) ?? date('Y-m-d');
                $groupKey = 'COD_' . trim((string)$despachoCodigo) . '_' . $fechaKey;
            } elseif (!empty($despachoNombre)) {
                $fechaKey = $this->parseFecha($this->getVal($data, ['fecha_siniestro', 'fecha'])) ?? date('Y-m-d');
                $groupKey = 'NOM_' . md5(trim((string)$despachoNombre)) . '_' . $fechaKey;
            } else {
                $groupKey = 'ROW_' . $filaNum;
            }

            $grupos[$groupKey][] = [
                'fila_num' => $filaNum,
                'data'     => $data,
            ];
        }

        if (empty($grupos)) {
            $this->errores[] = 'No se encontraron registros válidos para importar.';
            return;
        }

        // Procesar cada grupo dentro de una transacción
        DB::beginTransaction();
        try {
            foreach ($grupos as $groupKey => $filasGrupo) {
                // Tomar los datos de cabecera de la primera fila del grupo
                $primeraFila = $filasGrupo[0]['data'];
                $filaNumCabecera = $filasGrupo[0]['fila_num'];

                $codDespacho = $this->getVal($primeraFila, ['codigo_despacho', 'despacho_codigo', 'cod_despacho', 'codigo']);
                $nomDespacho = $this->getVal($primeraFila, ['nombre_despacho', 'despacho_nombre', 'despacho', 'juzgado']);

                // Buscar datos adicionales del despacho en base de datos si existe código
                $despachoDb = null;
                if (!empty($codDespacho)) {
                    $despachoDb = DB::table('despachos')
                        ->leftJoin('ciudades', 'despachos.codCiudad', '=', 'ciudades.codigoCiudad')
                        ->where('despachos.codigoDespacho', $codDespacho)
                        ->select(
                            'despachos.codigoDespacho',
                            'despachos.nombreDespacho',
                            'despachos.correoD',
                            'despachos.direccion',
                            'despachos.telefono',
                            'ciudades.nombreCiudad as ciudad'
                        )
                        ->first();
                }

                // Autocompletar datos del despacho si faltan
                $nombreFinal    = $nomDespacho ?: ($despachoDb->nombreDespacho ?? 'DESPACHO SIN NOMBRE');
                $ciudadFinal    = $this->getVal($primeraFila, ['ciudad', 'despacho_ciudad']) ?: ($despachoDb->ciudad ?? 'CALI');
                $direccionFinal = $this->getVal($primeraFila, ['direccion', 'despacho_direccion']) ?: ($despachoDb->direccion ?? null);
                $correoFinal    = $this->getVal($primeraFila, ['correo_despacho', 'despacho_correo', 'email_despacho', 'correo']) ?: ($despachoDb->correoD ?? null);

                // Titular del despacho
                $titularNombre   = $this->getVal($primeraFila, ['titular_nombre', 'titular', 'nombre_titular']);
                $titularCedula   = $this->getVal($primeraFila, ['titular_cedula', 'cedula_titular', 'cedula']);
                $titularCargo    = $this->getVal($primeraFila, ['titular_cargo', 'cargo_titular', 'cargo']);
                $titularCorreo   = $this->getVal($primeraFila, ['titular_correo', 'correo_titular', 'email_titular']);
                $titularTelefono = $this->getVal($primeraFila, ['titular_telefono', 'telefono_titular', 'telefono']);

                // Si no se suministró titular y tenemos el código del despacho, intentar autocompletar desde empleados
                if (empty($titularNombre) && !empty($codDespacho)) {
                    $empleadoDb = DB::table('empleados')
                        ->where('cod_despacho', $codDespacho)
                        ->whereIn('estado', ['A', 'ACTIVO', 'ACTIVE'])
                        ->orderByRaw("CASE WHEN UPPER(COALESCE(cargo_titular, '')) LIKE '%JUEZ%' THEN 0 ELSE 1 END")
                        ->select('cedulaE', 'nameE', 'lastnameE', 'cargo_titular')
                        ->first();

                    if ($empleadoDb) {
                        $titularNombre = trim("{$empleadoDb->nameE} {$empleadoDb->lastnameE}");
                        $titularCedula = $empleadoDb->cedulaE;
                        $titularCargo  = $empleadoDb->cargo_titular;
                    }
                }

                $fechaSiniestro = $this->parseFecha($this->getVal($primeraFila, ['fecha_siniestro', 'fecha'])) ?? date('Y-m-d');
                $estado         = strtolower(trim((string)$this->getVal($primeraFila, ['estado', 'estado_siniestro'], 'registrado')));
                if (!in_array($estado, ['borrador', 'registrado', 'enviado', 'en_revision', 'cerrado'])) {
                    $estado = 'registrado';
                }

                $obsGenerales   = $this->getVal($primeraFila, ['observaciones_generales', 'observacion_general', 'observaciones']);

                // Generar consecutivo correlativo único
                $consecutivo = $this->generarSiguienteConsecutivo();

                // Crear registro en encuesta_siniestros
                $siniestro = EncuestaSiniestro::create([
                    'consecutivo'             => $consecutivo,
                    'despacho_codigo'         => $codDespacho ? mb_strtoupper(trim((string)$codDespacho), 'UTF-8') : null,
                    'despacho_nombre'         => mb_strtoupper(trim((string)$nombreFinal), 'UTF-8'),
                    'despacho_correo'         => $correoFinal ? trim((string)$correoFinal) : null,
                    'despacho_ciudad'         => mb_strtoupper(trim((string)$ciudadFinal), 'UTF-8'),
                    'despacho_direccion'      => $direccionFinal ? mb_strtoupper(trim((string)$direccionFinal), 'UTF-8') : null,
                    'titular_nombre'          => $titularNombre ? mb_strtoupper(trim((string)$titularNombre), 'UTF-8') : null,
                    'titular_cedula'          => $titularCedula ? trim((string)$titularCedula) : null,
                    'titular_cargo'           => $titularCargo ? mb_strtoupper(trim((string)$titularCargo), 'UTF-8') : null,
                    'titular_correo'          => $titularCorreo ? trim((string)$titularCorreo) : null,
                    'titular_telefono'        => $titularTelefono ? trim((string)$titularTelefono) : null,
                    'fecha_siniestro'         => $fechaSiniestro,
                    'observaciones_generales' => $obsGenerales ? mb_strtoupper(trim((string)$obsGenerales), 'UTF-8') : null,
                    'estado'                  => $estado,
                    'user_id'                 => Auth::id() ?: 1,
                ]);

                $this->totalSiniestrosCreados++;
                $elementosDelSiniestro = 0;

                // Crear los elementos relacionados para cada fila del grupo
                foreach ($filasGrupo as $item) {
                    $d = $item['data'];

                    $tipoElem    = $this->getVal($d, ['tipo_elemento', 'tipo', 'tipo_de_equipo', 'elemento_tipo']);
                    $nombreElem  = $this->getVal($d, ['nombre_elemento', 'elemento', 'descripcion_elemento', 'nombre']);
                    $placaElem   = $this->getVal($d, ['placa', 'placa_inventario']);
                    $serialElem  = $this->getVal($d, ['serial', 'serie']);
                    $marcaElem   = $this->getVal($d, ['marca']);
                    $modeloElem  = $this->getVal($d, ['modelo']);
                    $estAnterior = $this->getVal($d, ['estado_anterior', 'estado_previo']);
                    $estPosterior= $this->getVal($d, ['estado_posterior', 'estado_actual', 'danio_estado']);
                    $descDano    = $this->getVal($d, ['descripcion_dano', 'dano', 'falla', 'dano_descripcion']);
                    $obsElem     = $this->getVal($d, ['observaciones_elemento', 'observaciones', 'observacion']);

                    // Si la fila no contiene información alguna del elemento, omitir elemento
                    if (empty($tipoElem) && empty($nombreElem) && empty($placaElem) && empty($serialElem) && empty($descDano)) {
                        continue;
                    }

                    // Determinar tipo de elemento por defecto
                    if (empty($tipoElem)) {
                        $tipoElem = !empty($nombreElem) ? $nombreElem : 'OTRO';
                    }

                    // Buscar si existe en inventarios para vincular inventario_id
                    $inventarioId = null;
                    if (!empty($placaElem)) {
                        $inv = DB::table('inventarios')
                            ->where('placaInventario', trim((string)$placaElem))
                            ->select('id', 'marca', 'modelo', 'serial')
                            ->first();

                        if ($inv) {
                            $inventarioId = $inv->id;
                            if (empty($marcaElem) && !empty($inv->marca)) {
                                $marcaElem = $inv->marca;
                            }
                            if (empty($modeloElem) && !empty($inv->modelo)) {
                                $modeloElem = $inv->modelo;
                            }
                            if (empty($serialElem) && !empty($inv->serial)) {
                                $serialElem = $inv->serial;
                            }
                        }
                    }

                    EncuestaSiniestroElemento::create([
                        'encuesta_siniestro_id' => $siniestro->id,
                        'inventario_id'         => $inventarioId,
                        'tipo_elemento'         => mb_strtoupper(trim((string)$tipoElem), 'UTF-8'),
                        'nombre_elemento'       => $nombreElem ? mb_strtoupper(trim((string)$nombreElem), 'UTF-8') : mb_strtoupper(trim((string)$tipoElem), 'UTF-8'),
                        'placa'                 => $placaElem ? mb_strtoupper(trim((string)$placaElem), 'UTF-8') : null,
                        'serial'                => $serialElem ? mb_strtoupper(trim((string)$serialElem), 'UTF-8') : null,
                        'marca'                 => $marcaElem ? mb_strtoupper(trim((string)$marcaElem), 'UTF-8') : null,
                        'modelo'                => $modeloElem ? mb_strtoupper(trim((string)$modeloElem), 'UTF-8') : null,
                        'estado_anterior'       => $estAnterior ? mb_strtoupper(trim((string)$estAnterior), 'UTF-8') : 'BUENO',
                        'estado_posterior'      => $estPosterior ? mb_strtoupper(trim((string)$estPosterior), 'UTF-8') : 'DAÑADO',
                        'descripcion_dano'      => $descDano ? mb_strtoupper(trim((string)$descDano), 'UTF-8') : 'AFECTACIÓN POR SINIESTRO',
                        'observaciones'         => $obsElem ? mb_strtoupper(trim((string)$obsElem), 'UTF-8') : null,
                    ]);

                    $this->totalElementosCreados++;
                    $elementosDelSiniestro++;
                }

                $this->siniestrosCreados[] = [
                    'id'          => $siniestro->id,
                    'consecutivo' => $siniestro->consecutivo,
                    'despacho'    => $siniestro->despacho_nombre,
                    'elementos'   => $elementosDelSiniestro,
                    'fecha'       => $siniestro->fecha_siniestro ? $siniestro->fecha_siniestro->format('Y-m-d') : null,
                ];
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Error en EncuestaSiniestroImport: ' . $e->getMessage() . ' en ' . $e->getFile() . ':' . $e->getLine());
            $this->errores[] = 'Error procesando la importación: ' . $e->getMessage();
        }
    }

    /**
     * Generar el siguiente consecutivo correlativo único
     */
    protected function generarSiguienteConsecutivo(): string
    {
        $this->ultimoConsecutivoNumero++;
        return $this->prefijoHoy . str_pad((string)$this->ultimoConsecutivoNumero, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Normalizar array de fila eliminando tildes, mayúsculas y espacios en las llaves
     */
    protected function normalizarFila(Collection|array $row): array
    {
        $salida = [];
        foreach ($row as $k => $v) {
            $keyLimpia = $this->limpiarTexto($k);
            $salida[$keyLimpia] = is_string($v) ? trim($v) : $v;
        }
        return $salida;
    }

    /**
     * Buscar valor en fila probando múltiples alias de columnas
     */
    protected function getVal(array $row, array $keys, $default = null)
    {
        foreach ($keys as $key) {
            $limpia = $this->limpiarTexto($key);
            if (isset($row[$limpia]) && $row[$limpia] !== '' && $row[$limpia] !== null) {
                return $row[$limpia];
            }
        }
        return $default;
    }

    /**
     * Limpiar texto para llaves de array (minúsculas, sin tildes ni símbolos)
     */
    protected function limpiarTexto(string $str): string
    {
        $str = mb_strtolower(trim($str), 'UTF-8');
        $str = str_replace(
            ['á', 'é', 'í', 'ó', 'ú', 'ñ', 'ü', ' ', '-', '.', '/', '\\'],
            ['a', 'e', 'i', 'o', 'u', 'n', 'u', '_', '_', '_', '_', '_'],
            $str
        );
        return preg_replace('/[^a-z0-9_]/', '', $str);
    }

    /**
     * Parsear fechas de Excel a formato YYYY-MM-DD
     */
    protected function parseFecha($valor): ?string
    {
        if (empty($valor)) {
            return null;
        }

        // Si es número de serie de Excel
        if (is_numeric($valor)) {
            try {
                return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject((float)$valor)->format('Y-m-d');
            } catch (\Throwable $e) {
                // Continuar a otros métodos
            }
        }

        $str = trim((string)$valor);

        // Si ya viene como YYYY-MM-DD
        if (preg_match('/^\d{4}-\d{2}-\d{2}/', $str)) {
            return substr($str, 0, 10);
        }

        // Si viene como DD/MM/YYYY o DD-MM-YYYY
        if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})/', $str, $matches)) {
            $dia = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
            $mes = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
            $anio = $matches[3];
            return "{$anio}-{$mes}-{$dia}";
        }

        try {
            return Carbon::parse($str)->format('Y-m-d');
        } catch (\Throwable $e) {
            return date('Y-m-d');
        }
    }
}

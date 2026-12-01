<?php

namespace App\Imports;

use App\Imports\Concerns\ParsesExcelDates;
use App\Models\Cargo;
use App\Models\Despacho;
use App\Models\Empleado;
use App\Models\Escalafon;
use App\Models\EscalafonRegistro;
use App\Models\Licencia;
use App\Models\NotaEscalafon;
use App\Models\ObservacionEscalafon;
use App\Models\Posesion;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class EscalafonImport implements ToCollection, WithHeadingRow, WithChunkReading
{
    use ParsesExcelDates;

    public int $rowsImported = 0;
    public int $rowsUpdated = 0;
    public int $rowsSkipped = 0;
    public int $rowsSkippedNoCedula = 0;
    public int $rowsErrors = 0;

    public function chunkSize(): int
    {
        return 200;
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            try {
                // 1. Validar que tenga Cedula PROP (obligatorio: filas sin Cedula PROP NO se registran)
                $cedulaProp = preg_replace('/[^0-9]/', '', (string) ($row['cedula_prop'] ?? ''));
                if (empty($cedulaProp) || $cedulaProp === '0') {
                    $this->rowsSkipped++;
                    $this->rowsSkippedNoCedula++;
                    continue;
                }

                // 2. Validar Código de Despacho Judicial
                $codigo = trim((string) ($row['codigo_despacho_judicial_udae_dj'] ?? $row['codigo_despacho_judicial_nomina_dj'] ?? ''));
                if ($codigo === '') {
                    $this->rowsSkipped++;
                    continue;
                }

                // 3. Despacho Judicial: validar existencia y actualizar solo campos con dato sin duplicar
                $despacho = $this->upsertDespacho($codigo, $row);

                // 4. Cargo: validar por (despacho_judicial_id, codigo_cargo) o (despacho_judicial_id, nombre_cargo) sin duplicar
                $cargo = $this->upsertCargo($despacho->codigoDespacho, $row);

                // 5. Empleado Propietario: validar si ya existe por cedulaE; si existe solo actualizar sus campos
                $propietario = $this->upsertEmpleado(
                    $cedulaProp,
                    $row['nombres_prop'] ?? null,
                    $row['apellidos_prop'] ?? null,
                    $row['genero_prop'] ?? null,
                    $row['tipo_de_nombramiento_propiedad_provisionalidad_posesion'] ?? 'PROPIEDAD',
                    $despacho->codigoDespacho,
                    false
                );

                // 6. Empleado Provisional (opcional): validar si ya existe por cedulaE; si existe solo actualizar
                $provisional = null;
                $cedulaProv = preg_replace('/[^0-9]/', '', (string) ($row['cedula_prov'] ?? ''));
                if (!empty($cedulaProv) && $cedulaProv !== '0') {
                    $provisional = $this->upsertEmpleado(
                        $cedulaProv,
                        $row['nombres_prov'] ?? null,
                        $row['apellidos_prov'] ?? null,
                        $row['genero_prov'] ?? null,
                        'PROVISIONAL',
                        $despacho->codigoDespacho,
                        true
                    );
                }

                // 7. Buscar registro de escalafón existente por relación (cargo + propietario, o cargo vacante sin propietario)
                $registro = EscalafonRegistro::where('cargo_id', $cargo->id)
                    ->where('persona_propietario_id', $propietario->id)
                    ->first();

                if (!$registro) {
                    $registro = EscalafonRegistro::where('cargo_id', $cargo->id)
                        ->whereNull('persona_propietario_id')
                        ->first();
                }

                $esNuevo = !$registro;

                // 8. Actualizar o crear entidades relacionadas reutilizando las existentes del registro para NO duplicar
                $escalafon = $this->upsertEscalafon($registro?->escalafon_id, $row);
                $posesion = $this->upsertPosesion($registro?->posesion_id, $row);
                $licencia = $this->upsertLicencia($registro?->licencia_id, $row);

                // 9. Guardar o actualizar EscalafonRegistro
                $observacionesCombinadas = implode(' | ', array_filter([
                    $this->clean($row['observacion_pre'] ?? null),
                    $this->clean($row['observacion_pre_2'] ?? null),
                    $this->clean($row['observacion_pre_3'] ?? null),
                ]));

                $actCsjvac = $this->clean($row['act_csjvac23_26'] ?? $row['act_csjvac2326'] ?? null);
                $comentarios = $this->clean($row['comentarios_circular_csjvac23_26_23_junio_2023'] ?? $row['comentarios_circular_csjvac2326_23_junio_2023'] ?? null);
                $fechaPosProv = $this->parseDate($row['fecha_de_posesion_prov'] ?? null);
                $estadoActual = $this->clean($row['estado_actual'] ?? null);
                $reporteLista = $this->clean($row['reporte_lista'] ?? null);

                if ($registro) {
                    $registro->persona_propietario_id = $propietario->id;
                    if ($provisional) {
                        $registro->persona_provisional_id = $provisional->id;
                    }
                    if ($escalafon) {
                        $registro->escalafon_id = $escalafon->id;
                    }
                    if ($posesion) {
                        $registro->posesion_id = $posesion->id;
                    }
                    if ($licencia) {
                        $registro->licencia_id = $licencia->id;
                    }
                    if ($fechaPosProv !== null) {
                        $registro->fecha_posesion_provisional = $fechaPosProv;
                    }
                    if ($actCsjvac !== null) {
                        $registro->act_csjvac = $actCsjvac;
                    }
                    if ($estadoActual !== null) {
                        $registro->estado_actual = $estadoActual;
                    }
                    if ($reporteLista !== null) {
                        $registro->reporte_lista = $reporteLista;
                    }
                    if ($observacionesCombinadas !== '') {
                        $registro->observaciones = $observacionesCombinadas;
                    }
                    if ($comentarios !== null) {
                        $registro->comentarios = $comentarios;
                    }
                    $registro->estado = 'activo';
                    $registro->save();
                } else {
                    $registro = EscalafonRegistro::create([
                        'cargo_id'                   => $cargo->id,
                        'persona_propietario_id'     => $propietario->id,
                        'persona_provisional_id'     => $provisional?->id,
                        'escalafon_id'               => $escalafon?->id,
                        'posesion_id'                => $posesion?->id,
                        'licencia_id'                => $licencia?->id,
                        'fecha_posesion_provisional' => $fechaPosProv,
                        'act_csjvac'                 => $actCsjvac,
                        'estado_actual'              => $estadoActual ?: 'PROPIEDAD',
                        'reporte_lista'              => $reporteLista,
                        'observaciones'              => $observacionesCombinadas ?: null,
                        'comentarios'                => $comentarios,
                        'estado'                     => 'activo',
                    ]);
                }

                // 10. Observaciones detalladas (sin duplicar por registro + tipo)
                foreach (['observacion_pre', 'observacion_pre_2', 'observacion_pre_3'] as $campo) {
                    $val = $this->clean($row[$campo] ?? null);
                    if ($val !== null) {
                        ObservacionEscalafon::updateOrCreate(
                            [
                                'escalafon_registro_id' => $registro->id,
                                'tipo'                  => $campo,
                            ],
                            ['observaciones' => $val]
                        );
                    }
                }

                // 11. Notas detalladas (sin duplicar por registro + tipo)
                foreach (['nota_1', 'nota_2', 'nota_3', 'nota_4', 'nota_5'] as $campo) {
                    $val = $this->clean($row[$campo] ?? null);
                    if ($val !== null) {
                        NotaEscalafon::updateOrCreate(
                            [
                                'escalafon_registro_id' => $registro->id,
                                'tipo'                  => $campo,
                            ],
                            ['notas' => $val]
                        );
                    }
                }

                if ($esNuevo) {
                    $this->rowsImported++;
                } else {
                    $this->rowsUpdated++;
                }
            } catch (\Throwable $e) {
                $this->rowsErrors++;
                Log::error('Error importando fila escalafón: ' . $e->getMessage(), [
                    'row' => $row->toArray(),
                ]);
            }
        }
    }

    private function upsertDespacho(string $codigo, Collection $row): Despacho
    {
        $despacho = Despacho::where('codigoDespacho', $codigo)->first();

        $updatableFields = array_filter([
            'especialidad'    => $this->clean($row['especialidad'] ?? null),
            'jurisdiccion'    => $this->clean($row['jurisdiccion'] ?? null),
            'tipo_despacho'   => $this->clean($row['tipo_de_despacho'] ?? null),
            'competencia'     => $this->clean($row['competencia'] ?? null),
            'subespecialidad' => $this->clean($row['subespecialidad'] ?? null),
            'orden'           => $this->clean($row['orden_dj'] ?? $row['orden'] ?? null),
            'transformado'    => $this->clean($row['despacho_transformado'] ?? null),
        ], fn ($v) => $v !== null);

        if ($despacho) {
            if (!empty($updatableFields)) {
                $despacho->update($updatableFields);
            }
            return $despacho;
        }

        $codCiudad = strlen($codigo) >= 5 ? substr($codigo, 0, 5) : null;

        return Despacho::create(array_merge([
            'codigoDespacho' => $codigo,
            'nombreDespacho' => $this->clean($row['despacho_judicial_dj'] ?? null) ?? ('DESPACHO ' . $codigo),
            'codCiudad'      => $codCiudad,
            'circuito'       => $this->clean($row['circuito'] ?? null),
            'districto'      => $this->clean($row['distrito'] ?? null),
            'estado'         => 'A',
        ], $updatableFields));
    }

    private function upsertCargo(string $codigoDespacho, Collection $row): Cargo
    {
        $nombreCargo = $this->clean($row['cargo_cargo'] ?? null) ?? 'SIN CARGO';
        $codigoCargo = $this->clean($row['codigo_cargo_cargo'] ?? null);

        $cargo = null;
        if ($codigoCargo !== null) {
            $cargo = Cargo::where('despacho_judicial_id', $codigoDespacho)
                ->where('codigo_cargo', $codigoCargo)
                ->first();
        }
        if (!$cargo) {
            $cargo = Cargo::where('despacho_judicial_id', $codigoDespacho)
                ->where('nombre_cargo', $nombreCargo)
                ->first();
        }

        $data = array_filter([
            'codigo_cargo'              => $codigoCargo,
            'nombre_cargo'              => $nombreCargo,
            'codigo_cargo_nomina'       => $this->clean($row['codigo_cargo_nomina_cargo'] ?? null),
            'codigo_registro_elegibles' => $this->clean($row['codigo_registro_elegibles_cargo'] ?? null),
            'grado'                     => $this->clean($row['grado_cargo'] ?? null),
            'acogimiento'               => $this->clean($row['acog_cargo'] ?? null),
            'id_ocurrencia_titular'     => $this->clean($row['id_ocurrencia_titular_cargo'] ?? null),
            'fecha_inicial_vinculacion' => $this->parseDate($row['fecha_inicial_de_vinculacion_a_la_rama_cargo'] ?? null),
            'estado_actual'             => $this->clean($row['estado_actual'] ?? null),
        ], fn ($v) => $v !== null);

        if ($cargo) {
            $cargo->update($data);
            return $cargo;
        }

        return Cargo::create(array_merge([
            'despacho_judicial_id' => $codigoDespacho,
            'nombre_cargo'         => $nombreCargo,
        ], $data));
    }

    private function upsertEmpleado(
        string $cedula,
        mixed $nombres,
        mixed $apellidos,
        mixed $genero,
        mixed $claseNombramiento,
        string $codigoDespacho,
        bool $forceProvisional
    ): Empleado {
        $empleado = Empleado::where('cedulaE', $cedula)->first();
        $isNew = !$empleado;
        if ($isNew) {
            $empleado = new Empleado();
            $empleado->cedulaE = $cedula;
        }

        if (($val = $this->clean($nombres)) !== null) {
            $empleado->nameE = $val;
        }
        if (($val = $this->clean($apellidos)) !== null) {
            $empleado->lastnameE = $val;
        }
        if (($val = $this->clean($genero)) !== null) {
            $empleado->genero = $val;
        }

        if ($forceProvisional) {
            if ($isNew || empty($empleado->clase_nombramiento)) {
                $empleado->clase_nombramiento = 'PROVISIONAL';
            }
        } elseif (($val = $this->clean($claseNombramiento)) !== null) {
            $empleado->clase_nombramiento = $val;
        } elseif ($isNew) {
            $empleado->clase_nombramiento = 'PROPIEDAD';
        }

        $empleado->estado = $empleado->estado ?: 'A';
        $empleado->cod_despacho = $codigoDespacho;
        $empleado->save();

        return $empleado;
    }

    private function upsertEscalafon(?int $existingId, Collection $row): ?Escalafon
    {
        $novedad = $this->clean($row['novedad_del_escalafon_esc'] ?? null);
        $tipoActo = $this->clean($row['tipo_de_acto_esc'] ?? null);
        $numeroActo = $this->clean($row['no_esc'] ?? null);
        $fechaActo = $this->parseDate($row['fecha_esc'] ?? null);
        $entidad = $this->clean($row['entidad_esc'] ?? null);
        $convocatoria = $this->clean($row['no_de_convocatoria'] ?? null);
        $estadoActual = $this->clean($row['estado_actual'] ?? null);

        if ($novedad === null && $tipoActo === null && $numeroActo === null && $fechaActo === null) {
            return $existingId ? Escalafon::find($existingId) : null;
        }

        $data = array_filter([
            'novedad'       => $novedad,
            'tipo_acto'     => $tipoActo,
            'numero_acto'   => $numeroActo,
            'fecha_acto'    => $fechaActo,
            'entidad'       => $entidad,
            'convocatoria'  => $convocatoria,
            'estado_actual' => $estadoActual,
        ], fn ($v) => $v !== null);

        if ($existingId && ($esc = Escalafon::find($existingId))) {
            $esc->update($data);
            return $esc;
        }

        $escQuery = Escalafon::where('tipo_acto', $tipoActo)
            ->where('numero_acto', $numeroActo)
            ->where('fecha_acto', $fechaActo);
        if ($numeroActo === null) {
            $escQuery->where('novedad', $novedad);
        }
        $esc = $escQuery->first();

        if ($esc) {
            $esc->update($data);
            return $esc;
        }

        return Escalafon::create($data);
    }

    private function upsertPosesion(?int $existingId, Collection $row): ?Posesion
    {
        $tipoNombramiento = $this->clean($row['tipo_de_nombramiento_propiedad_provisionalidad_posesion'] ?? null);
        $tipoActoAdtivo = $this->clean($row['tipo_de_acto_adtivo_posesion'] ?? null);
        $noActoAdtivo = $this->clean($row['no_de_acto_adtivo_de_nombramiento_posesion'] ?? null);
        $fechaActoAdmin = $this->parseDate($row['fecha_acto_administrativo'] ?? null);
        $fechaPosesion = $this->parseDate($row['fecha_de_posesion_posesion'] ?? null);

        if ($tipoNombramiento === null && $noActoAdtivo === null && $fechaPosesion === null) {
            return $existingId ? Posesion::find($existingId) : null;
        }

        $data = array_filter([
            'tipo_nombramiento'         => $tipoNombramiento,
            'tipo_acto_adtivo'          => $tipoActoAdtivo,
            'no_acto_adtivo'            => $noActoAdtivo,
            'fecha_acto_administrativo' => $fechaActoAdmin,
            'fecha_posesion'            => $fechaPosesion,
        ], fn ($v) => $v !== null);

        if ($existingId && ($pos = Posesion::find($existingId))) {
            $pos->update($data);
            return $pos;
        }

        $posQuery = Posesion::where('no_acto_adtivo', $noActoAdtivo)
            ->where('fecha_posesion', $fechaPosesion);
        if ($noActoAdtivo === null) {
            $posQuery->where('tipo_nombramiento', $tipoNombramiento);
        }
        $pos = $posQuery->first();

        if ($pos) {
            $pos->update($data);
            return $pos;
        }

        return Posesion::create($data);
    }

    private function upsertLicencia(?int $existingId, Collection $row): ?Licencia
    {
        $noRes = $this->clean($row['no_resolucion_lic'] ?? null);
        $fecha = $this->parseDate($row['fecha_lic'] ?? null);
        $tiempo = $this->clean($row['tiempo_lic'] ?? null);

        if ($noRes === null && $tiempo === null && $fecha === null) {
            return $existingId ? Licencia::find($existingId) : null;
        }

        $data = array_filter([
            'no_resolucion' => $noRes,
            'fecha'         => $fecha,
            'tiempo'        => $tiempo,
        ], fn ($v) => $v !== null);

        if ($existingId && ($lic = Licencia::find($existingId))) {
            $lic->update($data);
            return $lic;
        }

        $licQuery = Licencia::where('no_resolucion', $noRes)
            ->where('fecha', $fecha);
        if ($noRes === null) {
            $licQuery->where('tiempo', $tiempo);
        }
        $lic = $licQuery->first();

        if ($lic) {
            $lic->update($data);
            return $lic;
        }

        return Licencia::create($data);
    }

    private function clean(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }
        $trimmed = trim((string) $value);
        return ($trimmed === '' || strtolower($trimmed) === 'null') ? null : $trimmed;
    }

    private function parseDate($value): ?string
    {
        return $this->parseExcelDate($value);
    }
}

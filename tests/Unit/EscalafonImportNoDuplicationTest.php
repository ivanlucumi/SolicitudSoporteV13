<?php

namespace Tests\Unit;

use App\Imports\EscalafonImport;
use App\Models\Cargo;
use App\Models\Despacho;
use App\Models\Empleado;
use App\Models\Escalafon;
use App\Models\EscalafonRegistro;
use App\Models\Licencia;
use App\Models\NotaEscalafon;
use App\Models\ObservacionEscalafon;
use App\Models\Posesion;
use App\Services\EscalafonBackupService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EscalafonImportNoDuplicationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (!Schema::hasTable('despachos')) {
            Schema::create('despachos', function (Blueprint $table) {
                $table->string('codigoDespacho', 50)->primary();
                $table->string('nombreDespacho', 255)->nullable();
                $table->string('codCiudad', 20)->nullable();
                $table->string('circuito', 100)->nullable();
                $table->string('districto', 100)->nullable();
                $table->string('jurisdiccion', 100)->nullable();
                $table->string('tipo_despacho', 100)->nullable();
                $table->string('competencia', 100)->nullable();
                $table->string('especialidad', 100)->nullable();
                $table->string('subespecialidad', 100)->nullable();
                $table->string('orden', 100)->nullable();
                $table->string('transformado', 100)->nullable();
                $table->string('estado', 10)->default('A');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('empleados')) {
            Schema::create('empleados', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('cedulaE')->unique();
                $table->string('nameE', 255)->nullable();
                $table->string('lastnameE', 255)->nullable();
                $table->string('genero', 20)->nullable();
                $table->string('clase_nombramiento', 100)->nullable();
                $table->string('cod_despacho', 50)->nullable();
                $table->string('estado', 20)->default('A');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('cargos')) {
            Schema::create('cargos', function (Blueprint $table) {
                $table->id();
                $table->string('despacho_judicial_id', 50)->nullable();
                $table->string('codigo_cargo', 50)->nullable();
                $table->string('codigo_cargo_nomina', 50)->nullable();
                $table->text('codigo_registro_elegibles')->nullable();
                $table->string('nombre_cargo', 255)->default('SIN CARGO');
                $table->string('grado', 50)->nullable();
                $table->text('acogimiento')->nullable();
                $table->string('id_ocurrencia_titular', 100)->nullable();
                $table->date('fecha_inicial_vinculacion')->nullable();
                $table->string('estado_actual', 100)->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('escalafon')) {
            Schema::create('escalafon', function (Blueprint $table) {
                $table->id();
                $table->text('novedad')->nullable();
                $table->string('tipo_acto', 100)->nullable();
                $table->string('numero_acto', 100)->nullable();
                $table->date('fecha_acto')->nullable();
                $table->text('entidad')->nullable();
                $table->text('convocatoria')->nullable();
                $table->string('estado_actual', 100)->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('posesiones')) {
            Schema::create('posesiones', function (Blueprint $table) {
                $table->id();
                $table->text('tipo_nombramiento')->nullable();
                $table->text('tipo_acto_adtivo')->nullable();
                $table->text('no_acto_adtivo')->nullable();
                $table->date('fecha_acto_administrativo')->nullable();
                $table->date('fecha_posesion')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('licencias')) {
            Schema::create('licencias', function (Blueprint $table) {
                $table->id();
                $table->text('no_resolucion')->nullable();
                $table->date('fecha')->nullable();
                $table->text('tiempo')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('escalafon_registros')) {
            Schema::create('escalafon_registros', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('cargo_id')->nullable();
                $table->unsignedBigInteger('persona_propietario_id')->nullable();
                $table->unsignedBigInteger('persona_provisional_id')->nullable();
                $table->unsignedBigInteger('escalafon_id')->nullable();
                $table->unsignedBigInteger('posesion_id')->nullable();
                $table->unsignedBigInteger('licencia_id')->nullable();
                $table->date('fecha_posesion_provisional')->nullable();
                $table->text('act_csjvac')->nullable();
                $table->string('estado_actual', 100)->nullable();
                $table->text('reporte_lista')->nullable();
                $table->text('observaciones')->nullable();
                $table->text('comentarios')->nullable();
                $table->string('estado', 50)->default('activo');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('notas_escalafon')) {
            Schema::create('notas_escalafon', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('escalafon_registro_id');
                $table->string('tipo', 50);
                $table->text('notas')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('observaciones_escalafon')) {
            Schema::create('observaciones_escalafon', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('escalafon_registro_id');
                $table->string('tipo', 50);
                $table->text('observaciones')->nullable();
                $table->timestamps();
            });
        }
    }

    public function test_rows_without_cedula_prop_are_skipped_and_updates_do_not_duplicate(): void
    {
        $rowSinCedula = collect([
            'codigo_despacho_judicial_udae_dj' => '760013105001',
            'despacho_judicial_dj'             => 'JUZGADO 001 LABORAL DE CALI',
            'cargo_cargo'                      => 'CITADOR',
            'codigo_cargo_cargo'               => '999',
            'cedula_prop'                      => '',
            'cedula_prov'                      => '88888888',
            'nombres_prov'                     => 'SIN PROPIETARIO',
        ]);

        $rowValida = collect([
            'codigo_despacho_judicial_udae_dj'                        => '760013105001',
            'despacho_judicial_dj'                                    => 'JUZGADO 001 LABORAL DE CALI',
            'especialidad'                                            => 'Laboral',
            'cargo_cargo'                                             => 'SECRETARIO',
            'codigo_cargo_cargo'                                      => '101',
            'cedula_prop'                                             => '1144009988',
            'nombres_prop'                                            => 'MARIA',
            'apellidos_prop'                                          => 'LOPEZ',
            'genero_prop'                                             => 'F',
            'novedad_del_escalafon_esc'                               => 'INSCRIPCION',
            'tipo_de_acto_esc'                                        => 'ACUERDO',
            'no_esc'                                                  => '001',
            'fecha_esc'                                               => '25/11/2022',
            'tipo_de_nombramiento_propiedad_provisionalidad_posesion' => 'PROPIEDAD',
            'no_de_acto_adtivo_de_nombramiento_posesion'              => 'RES-10',
            'fecha_de_posesion_posesion'                              => '01/12/2022',
            'no_resolucion_lic'                                       => 'LIC-01',
            'fecha_lic'                                               => '10/01/2023',
            'tiempo_lic'                                              => '30 DIAS',
            'observacion_pre'                                         => 'OBS 1',
            'nota_1'                                                  => 'NOTA 1',
        ]);

        $importer = new EscalafonImport();
        $importer->collection(new Collection([$rowSinCedula, $rowValida]));

        $this->assertSame(1, $importer->rowsImported);
        $this->assertSame(1, $importer->rowsSkippedNoCedula);
        $this->assertSame(1, Empleado::count());
        $this->assertSame(1, Cargo::count());
        $this->assertSame(1, EscalafonRegistro::count());

        // Reimportar la misma cédula con datos actualizados y provisional nuevo -> NO debe duplicar ninguna tabla
        // y en despachos solo debe actualizar los 7 campos permitidos (sin cambiar nombreDespacho ni codCiudad)
        $rowActualizada = $rowValida->merge([
            'despacho_judicial_dj'      => 'NOMBRE QUE NO DEBE CAMBIAR',
            'jurisdiccion'              => 'ORDINARIA',
            'tipo_de_despacho'          => 'JUZGADO',
            'competencia'               => 'PRIMERA INSTANCIA',
            'subespecialidad'           => 'LABORAL DEL CIRCUITO',
            'orden_dj'                  => 'CIRCUITO',
            'despacho_transformado'     => 'NO',
            'nombres_prop'              => 'MARIA FERNANDA',
            'novedad_del_escalafon_esc' => 'ACTUALIZACION',
            'tiempo_lic'                => '60 DIAS',
            'cedula_prov'               => '99001122',
            'nombres_prov'              => 'CARLOS',
            'apellidos_prov'            => 'RUIZ',
            'nota_1'                    => 'NOTA 1 ACTUALIZADA',
        ]);

        $importer2 = new EscalafonImport();
        $importer2->collection(new Collection([$rowActualizada]));

        $this->assertSame(0, $importer2->rowsImported);
        $this->assertSame(1, $importer2->rowsUpdated);
        $this->assertSame(1, Despacho::count());
        $despachoActualizado = Despacho::where('codigoDespacho', '760013105001')->first();
        $this->assertSame('JUZGADO 001 LABORAL DE CALI', $despachoActualizado->nombreDespacho);
        $this->assertSame('ORDINARIA', $despachoActualizado->jurisdiccion);
        $this->assertSame('CIRCUITO', $despachoActualizado->orden);
        $this->assertSame(1, Cargo::count());
        $this->assertSame(2, Empleado::count()); // Propietario + Provisional
        $this->assertSame(1, Escalafon::count());
        $this->assertSame(1, Posesion::count());
        $this->assertSame(1, Licencia::count());
        $this->assertSame(1, EscalafonRegistro::count());
        $this->assertSame(1, ObservacionEscalafon::count());
        $this->assertSame(1, NotaEscalafon::count());

        $this->assertSame('MARIA FERNANDA', Empleado::where('cedulaE', '1144009988')->value('nameE'));
        $this->assertSame('ACTUALIZACION', Escalafon::first()->novedad);
        $this->assertSame('60 DIAS', Licencia::first()->tiempo);
        $this->assertSame('NOTA 1 ACTUALIZADA', NotaEscalafon::first()->notas);
    }

    public function test_backup_and_restore_recovers_all_escalafon_tables(): void
    {
        Storage::fake('backups');

        $this->test_rows_without_cedula_prop_are_skipped_and_updates_do_not_duplicate();

        $backupService = new EscalafonBackupService();
        $backupPath = $backupService->createBackup();

        $this->assertTrue(Storage::disk('backups')->exists($backupPath));

        // Simular fallo / pérdida de datos
        EscalafonRegistro::query()->delete();
        Cargo::query()->delete();
        $this->assertSame(0, EscalafonRegistro::count());
        $this->assertSame(0, Cargo::count());

        // Restaurar desde el backup
        $backupService->restoreBackup($backupPath);

        $this->assertSame(1, EscalafonRegistro::count());
        $this->assertSame(1, Cargo::count());
        $this->assertSame(2, Empleado::count());
    }
}

<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Empleado;
use App\Models\Despacho;
use App\Models\Cargo;
use App\Models\Escalafon;
use App\Models\Posesion;
use App\Models\Licencia;
use App\Models\EscalafonRegistro;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;

class EscalafonCarreraModuleTest extends TestCase
{
    private User $adminUser;
    private Empleado $empleado;
    private Empleado $empleadoProvisional;
    private EscalafonRegistro $registro;
    private EscalafonRegistro $registroProvisional;

    protected function setUp(): void
    {
        parent::setUp();

        if (! Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('cedula')->nullable();
                $table->string('name')->default('Admin');
                $table->string('lastname')->nullable()->default('User');
                $table->string('email')->unique();
                $table->string('password');
                $table->string('rol')->default('1');
                $table->string('tipo_rol')->nullable()->default('ADMINISTRADOR');
                $table->string('sede_ciudad')->nullable();
                $table->string('requerimiento')->nullable();
                $table->string('lleno_form_dig')->nullable();
                $table->integer('cambiopassword')->default(1);
                $table->rememberToken();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('empleados')) {
            Schema::create('empleados', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('cedulaE')->unique();
                $table->string('nameE', 255)->nullable();
                $table->string('lastNameE', 255)->nullable();
                $table->string('genero', 20)->nullable();
                $table->string('email', 255)->nullable();
                $table->string('telefono', 50)->nullable();
                $table->string('direccion', 255)->nullable();
                $table->string('ciudad', 100)->nullable();
                $table->string('clase_nombramiento', 100)->nullable();
                $table->string('cod_cargo', 50)->nullable();
                $table->string('cargo_titular', 255)->nullable();
                $table->string('cod_dependencia', 50)->nullable();
                $table->string('dependencia_titular', 255)->nullable();
                $table->string('ciudad_ubicacion_laboral', 100)->nullable();
                $table->string('cod_despacho', 50)->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('ciudades')) {
            Schema::create('ciudades', function (Blueprint $table) {
                $table->string('codigoCiudad', 50)->primary();
                $table->string('nombreCiudad', 255)->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('despachos')) {
            Schema::create('despachos', function (Blueprint $table) {
                $table->id('idDespacho');
                $table->string('codigoDespacho', 50)->nullable()->index();
                $table->string('nombreDespacho', 255)->nullable();
                $table->string('emailDespacho', 255)->nullable();
                $table->string('telefonoDespacho', 50)->nullable();
                $table->string('direccionDespacho', 255)->nullable();
                $table->string('codCiudad', 50)->nullable();
                $table->string('especialidad', 100)->nullable();
                $table->string('circuito', 100)->nullable();
                $table->string('districto', 100)->nullable();
                $table->string('codigoDaneMunicipio', 20)->nullable();
                $table->string('nombreMunicipio', 100)->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('cargos')) {
            Schema::create('cargos', function (Blueprint $table) {
                $table->id();
                $table->string('despacho_judicial_id', 50)->nullable();
                $table->string('nombre_cargo', 255)->nullable();
                $table->string('grado', 50)->nullable();
                $table->string('codigo_cargo', 50)->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('escalafon')) {
            Schema::create('escalafon', function (Blueprint $table) {
                $table->id();
                $table->string('fecha_acuerdo', 50)->nullable();
                $table->string('fecha_resolucion', 50)->nullable();
                $table->string('numero_resolucion', 100)->nullable();
                $table->string('numero_acuerdo', 100)->nullable();
                $table->text('observacion')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('posesiones')) {
            Schema::create('posesiones', function (Blueprint $table) {
                $table->id();
                $table->string('fecha_nombramiento', 50)->nullable();
                $table->string('fecha_posesion', 50)->nullable();
                $table->string('fecha_confirmacion', 50)->nullable();
                $table->string('fecha_terminacion', 50)->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('licencias')) {
            Schema::create('licencias', function (Blueprint $table) {
                $table->id();
                $table->string('fecha_inicio_licencia', 50)->nullable();
                $table->string('fecha_terminacion_licencia', 50)->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('escalafon_registros')) {
            Schema::create('escalafon_registros', function (Blueprint $table) {
                $table->id();
                $table->foreignId('cargo_id')->nullable();
                $table->foreignId('persona_propietario_id')->nullable();
                $table->foreignId('persona_provisional_id')->nullable();
                $table->foreignId('escalafon_id')->nullable();
                $table->foreignId('posesion_id')->nullable();
                $table->foreignId('licencia_id')->nullable();
                $table->string('estado', 50)->default('ACTIVO');
                $table->string('estado_actual', 100)->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('notas_escalafon')) {
            Schema::create('notas_escalafon', function (Blueprint $table) {
                $table->id();
                $table->foreignId('escalafon_registro_id')->nullable();
                $table->text('nota')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('observaciones_escalafon')) {
            Schema::create('observaciones_escalafon', function (Blueprint $table) {
                $table->id();
                $table->foreignId('escalafon_registro_id')->nullable();
                $table->text('observacion')->nullable();
                $table->timestamps();
            });
        }

        $this->adminUser = User::firstOrCreate(
            ['email' => 'admin_test@ramajudicial.gov.co'],
            [
                'name' => 'Admin',
                'lastname' => 'Escalafon',
                'password' => Hash::make('password123'),
                'rol' => '1',
                'tipo_rol' => 'ADMINISTRADOR',
                'cambiopassword' => 1,
            ]
        );

        $this->empleado = Empleado::firstOrCreate(
            ['cedulaE' => 12345678],
            [
                'nameE' => 'CARLOS ANDRES',
                'lastnameE' => 'PEREZ LOPEZ',
                'genero' => 'MASCULINO',
                'email' => 'carlos.perez@test.gov.co',
            ]
        );

        if (Schema::hasTable('ciudades')) {
            \App\Models\Ciudad::firstOrCreate(
                ['codigoCiudad' => '76001'],
                ['nombreCiudad' => 'CALI']
            );
        }

        $despacho = Despacho::firstOrCreate(
            ['codigoDespacho' => '760013105001'],
            [
                'nombreDespacho' => 'JUZGADO 1 CIVIL MUNICIPAL DE CALI',
                'codCiudad' => '76001',
                'especialidad' => 'Civil',
                'circuito' => 'CALI',
            ]
        );

        $cargo = Cargo::firstOrCreate(
            ['despacho_judicial_id' => '760013105001', 'nombre_cargo' => 'SECRETARIO'],
            ['grado' => '10', 'codigo_cargo' => 'SEC01']
        );

        $escalafon = Escalafon::create([
            'numero_resolucion' => 'RES-2024-001',
            'fecha_resolucion' => '2024-01-15',
        ]);

        $posesion = Posesion::create([
            'fecha_posesion' => '2024-02-01',
        ]);

        $licencia = Licencia::create([]);

        $this->registro = EscalafonRegistro::firstOrCreate(
            ['persona_propietario_id' => $this->empleado->id],
            [
                'cargo_id' => $cargo->id,
                'escalafon_id' => $escalafon->id,
                'posesion_id' => $posesion->id,
                'licencia_id' => $licencia->id,
                'estado' => 'ACTIVO',
            ]
        );

        $this->empleadoProvisional = Empleado::firstOrCreate(
            ['cedulaE' => 87654321],
            [
                'nameE' => 'MARIA FERNANDA',
                'lastnameE' => 'GOMEZ RUIZ',
                'genero' => 'FEMENINO',
                'email' => 'maria.gomez@test.gov.co',
                'clase_nombramiento' => 'PROVISIONAL',
            ]
        );

        $this->registroProvisional = EscalafonRegistro::firstOrCreate(
            ['persona_provisional_id' => $this->empleadoProvisional->id],
            [
                'cargo_id' => $cargo->id,
                'persona_propietario_id' => null,
                'estado' => 'ACTIVO',
                'estado_actual' => 'PROVISIONAL',
            ]
        );
    }

    public function test_consulta_escalafon_form_loads()
    {
        $response = $this->get('/usuarios/consulta-escalafon/siris');
        $response->assertStatus(200);
        $response->assertSee('Consulta Escalafón');
    }

    public function test_consulta_escalafon_finds_employee()
    {
        $response = $this->get('/usuarios/consulta-escalafon/siris?cedula=' . $this->empleado->cedulaE . '&email=test@correo.com');
        $response->assertStatus(200);
        $response->assertSee($this->empleado->nameE);
        $response->assertSee('Descargar Certificado (PDF)');
    }

    public function test_direct_pdf_certificate_download()
    {
        $response = $this->get('/certificado/escalafon/descargar-directo/' . $this->empleado->cedulaE);
        $response->assertStatus(200);
        $this->assertEquals('application/pdf', $response->headers->get('content-type'));
    }

    public function test_provisional_employee_cannot_download_certificate()
    {
        // En la consulta de usuario, no debe aparecer el botón de descarga y debe aparecer el mensaje de alerta
        $response = $this->get('/usuarios/consulta-escalafon/siris?cedula=' . $this->empleadoProvisional->cedulaE);
        $response->assertStatus(200);
        $response->assertSee($this->empleadoProvisional->nameE);
        $response->assertDontSee('Descargar Certificado (PDF)');
        $response->assertSee('PROVISIONAL');
        $response->assertSee('solo se expide a funcionarios nombrados en');

        // Al intentar descargar directamente, debe rebotar
        $directDownload = $this->get('/certificado/escalafon/descargar-directo/' . $this->empleadoProvisional->cedulaE);
        $directDownload->assertStatus(302);
        $directDownload->assertSessionHas('swal_error');
    }

    public function test_admin_escalafon_index_requires_auth()
    {
        $response = $this->get('/despachos/index.escalafon');
        $response->assertRedirect('/login');
    }

    public function test_admin_escalafon_index_accessible_by_admin()
    {
        $response = $this->actingAs($this->adminUser)->get('/despachos/index.escalafon');
        $response->assertStatus(200);
        $response->assertSee('Gestión Integral de Escalafón');
        $response->assertSee('Nuevo Registro Manual');
        $response->assertSee('Cargar Excel');
        $response->assertSee('Código');
        $response->assertSee('Despacho Judicial');
        $response->assertSee('Ciudad / Municipio');
        $response->assertSee('Especialidad');
        $response->assertSee('760013105001');
        $response->assertSee('JUZGADO 1 CIVIL MUNICIPAL DE CALI');
    }

    public function test_admin_escalafon_filter_by_ciudad_and_especialidad()
    {
        $response = $this->actingAs($this->adminUser)->get('/despachos/index.escalafon?ciudad=76001&especialidad=Civil');
        $response->assertStatus(200);
        $response->assertSee('JUZGADO 1 CIVIL MUNICIPAL DE CALI');
        $response->assertSee('760013105001');
    }

    public function test_admin_download_template()
    {
        $response = $this->actingAs($this->adminUser)->get('/despachos/escalafon/plantilla-excel');
        $response->assertStatus(200);
        $this->assertStringContainsString('spreadsheetml', $response->headers->get('content-type'));
    }

    public function test_escalafon_relationships_integrity()
    {
        $registro = EscalafonRegistro::with([
            'cargo.despachoJudicial',
            'propietario',
            'provisional',
            'escalafon',
            'posesion',
            'licencia',
            'notas',
            'observacionesRel'
        ])->find($this->registro->id);

        $this->assertNotNull($registro);
        $this->assertInstanceOf(Cargo::class, $registro->cargo);
        if ($registro->cargo->despachoJudicial) {
            $this->assertInstanceOf(Despacho::class, $registro->cargo->despachoJudicial);
        }
        if ($registro->propietario) {
            $this->assertInstanceOf(Empleado::class, $registro->propietario);
        }
    }

    public function test_solo_descarga_certificado_si_existe_en_public_html_escalafon()
    {
        \Illuminate\Support\Facades\Storage::fake('Escalafon');

        $sinPdf = Empleado::create([
            'cedulaE'            => '9999888877',
            'nameE'              => 'SIN',
            'lastNameE'          => 'ARCHIVO',
            'clase_nombramiento' => 'PROPIEDAD',
        ]);

        EscalafonRegistro::create([
            'cargo_id'               => $this->registro->cargo_id,
            'persona_propietario_id' => $sinPdf->id,
            'estado_actual'          => 'PROPIEDAD',
            'estado'                 => 'activo',
        ]);

        $response = $this->get('/certificado/escalafon/descargar-directo/9999888877');
        $response->assertStatus(302);
        $response->assertSessionHas('swal_error');
        $this->assertFalse(\Illuminate\Support\Facades\Storage::disk('Escalafon')->exists('9999888877.pdf'));
    }

    public function test_admin_puede_borrar_informacion_escalafon_con_backup_previo()
    {
        \Illuminate\Support\Facades\Storage::fake('backups');

        $response = $this->actingAs($this->adminUser)->post('/despachos/escalafon/limpiar-informacion');

        $response->assertRedirect('/despachos/index.escalafon');
        $response->assertSessionHas('success');
        $this->assertSame(0, EscalafonRegistro::count());
        $this->assertSame(0, Cargo::count());
        $this->assertGreaterThan(0, Empleado::count());
        $this->assertGreaterThan(0, Despacho::count());
        $this->assertNotEmpty(\Illuminate\Support\Facades\Storage::disk('backups')->files('escalafon'));
    }

    public function test_admin_eliminar_registro_individual_elimina_relaciones_con_backup()
    {
        \Illuminate\Support\Facades\Storage::fake('backups');

        $escId = $this->registro->escalafon_id;
        $posId = $this->registro->posesion_id;

        $response = $this->actingAs($this->adminUser)->delete('/despachos/show.escalafon/delete/' . $this->registro->id);

        $response->assertRedirect('/despachos/index.escalafon');
        $response->assertSessionHas('success');
        $this->assertNull(EscalafonRegistro::find($this->registro->id));
        $this->assertNull(Escalafon::find($escId));
        $this->assertNull(Posesion::find($posId));
        $this->assertNotEmpty(\Illuminate\Support\Facades\Storage::disk('backups')->files('escalafon'));
    }

    public function test_estadisticas_dashboard_suman_exactamente_el_total()
    {
        // Agregar un registro vacante para validar las 3 categorías (propiedad + provisionalidad + vacante = total)
        EscalafonRegistro::create([
            'cargo_id'      => $this->registro->cargo_id,
            'estado_actual' => 'VACANTE',
            'estado'        => 'activo',
        ]);

        $response = $this->actingAs($this->adminUser)->get('/despachos/index.escalafon');
        $response->assertStatus(200);

        $total       = $response->viewData('totalRegistros');
        $propiedad   = $response->viewData('totalPropiedad');
        $provisional = $response->viewData('totalProvisional');
        $vacantes    = $response->viewData('totalVacantes');

        $this->assertSame($total, $propiedad + $provisional + $vacantes);
        $this->assertSame(0, $total - $propiedad - $provisional - $vacantes);
    }
}

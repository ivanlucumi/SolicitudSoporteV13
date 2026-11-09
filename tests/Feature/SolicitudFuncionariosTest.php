<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Empleado;
use App\Models\SolicitudUsuarioSoporte;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SolicitudFuncionariosTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // 1. Crear tabla users si no existe en SQLite in-memory
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('cedula')->nullable();
                $table->string('name')->default('Test');
                $table->string('lastname')->nullable()->default('User');
                $table->string('email')->unique();
                $table->string('password');
                $table->string('rol')->default('3');
                $table->string('tipo_rol')->nullable();
                $table->integer('cambiopassword')->default(1);
                $table->rememberToken();
                $table->timestamps();
            });
        }

        // 2. Crear tabla empleados si no existe en SQLite in-memory
        if (!Schema::hasTable('empleados')) {
            Schema::create('empleados', function (Blueprint $table) {
                $table->id();
                $table->string('cedulaE')->index();
                $table->string('nameE')->nullable();
                $table->string('lastnameE')->nullable();
                $table->string('cargo_titular')->nullable();
                $table->string('dependencia_titular')->nullable();
                $table->string('cod_despacho')->nullable();
                $table->string('estado')->default('ACTIVO');
                $table->timestamps();
            });
        }

        // 3. Crear tabla solicitud_usuario_soportes si no existe
        if (!Schema::hasTable('solicitud_usuario_soportes')) {
            Schema::create('solicitud_usuario_soportes', function (Blueprint $table) {
                $table->id();
                $table->string('id_despacho')->nullable();
                $table->string('email_despacho')->nullable();
                $table->string('despacho')->nullable();
                $table->string('id_funcionario')->nullable();
                $table->string('medio_solicitud')->nullable();
                $table->string('funcionario')->nullable();
                $table->string('tipo_solicitud')->nullable();
                $table->text('solicitud')->nullable();
                $table->string('anexo')->nullable();
                $table->string('acta')->nullable();
                $table->dateTime('fecha_solicitud')->nullable();
                $table->text('respuesta')->nullable();
                $table->string('estado')->default('ABIERTO');
                $table->dateTime('fecha_solucion')->nullable();
                $table->string('id_user')->nullable();
                $table->string('quien_da_solucion')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * 1. Usuario sin autenticar es redirigido al login
     */
    public function test_usuario_no_autenticado_es_redirigido_al_login(): void
    {
        $response = $this->get('/usuarios/solicitud/funcionarios');
        $response->assertRedirect('/login');
    }

    /**
     * 2. Vista carga con los 4 formatos y la opción de soporte dominio mejorada
     */
    public function test_pantalla_solicitud_funcionarios_carga_correctamente_para_usuario(): void
    {
        $user = User::create([
            'name'           => 'Juzgado 01',
            'lastname'       => 'Penal',
            'cedula'         => '11112222',
            'email'          => 'j01pmpcali@cendoj.gov.co',
            'password'       => bcrypt('password123'),
            'rol'            => '3',
            'cambiopassword' => 1,
        ]);

        $response = $this->actingAs($user)->get('/usuarios/solicitud/funcionarios');

        $response->assertStatus(200);
        $response->assertSee('Formato Solicitud VPN Remoto');
        $response->assertSee('Formato Firma Electrónica');
        $response->assertSee('Formato Justicia XXI Web');
        $response->assertSee('Formato Solicitud Usuario SGDE');
        $response->assertSee('SOPORTE USUARIO DOMINIO (Desbloqueo / Restablecimiento de clave)');
        $response->assertSee('btnBuscarCedula');
        $response->assertSee('id_funcionario');
        $response->assertSee('funcionario');
    }

    /**
     * 3. Consulta de cédula retorna los datos cuando el empleado existe en la base de datos
     */
    public function test_consulta_cedula_retorna_datos_cuando_empleado_existe(): void
    {
        $user = User::create([
            'name'           => 'Juzgado 02',
            'lastname'       => 'Penal',
            'cedula'         => '22223333',
            'email'          => 'j02pmpcali@cendoj.gov.co',
            'password'       => bcrypt('password123'),
            'rol'            => '3',
            'cambiopassword' => 1,
        ]);

        Empleado::create([
            'cedulaE'             => '987654321',
            'nameE'               => 'CARLOS ALBERTO',
            'lastnameE'           => 'PEREZ GOMEZ',
            'cargo_titular'       => 'OFICIAL MAYOR',
            'dependencia_titular' => 'JUZGADO 02 PENAL MUNICIPAL',
        ]);

        $response = $this->actingAs($user)->getJson('/usuarios/consulta/cedula/corte/987654321');

        $response->assertStatus(200);
        $response->assertJson([
            'cedulaE'   => '987654321',
            'nameE'     => 'CARLOS ALBERTO',
            'lastnameE' => 'PEREZ GOMEZ',
        ]);
    }

    /**
     * 4. Consulta de cédula retorna objeto vacío cuando el empleado NO existe (sin error)
     */
    public function test_consulta_cedula_retorna_objeto_vacio_cuando_empleado_no_existe(): void
    {
        $user = User::create([
            'name'           => 'Juzgado 03',
            'lastname'       => 'Civil',
            'cedula'         => '33334444',
            'email'          => 'j03civ@cendoj.gov.co',
            'password'       => bcrypt('password123'),
            'rol'            => '3',
            'cambiopassword' => 1,
        ]);

        $response = $this->actingAs($user)->getJson('/usuarios/consulta/cedula/corte/9999999999');

        $response->assertStatus(200);
        $data = $response->json();
        $this->assertEmpty((array)$data);
    }

    /**
     * 5. Almacenamiento de solicitud permitiendo escribir el nombre manual cuando no existe empleado
     */
    public function test_guardar_solicitud_con_nombre_manual_cuando_no_existe_empleado(): void
    {
        Storage::fake('soportes');

        $user = User::create([
            'name'           => 'Juzgado 04',
            'lastname'       => 'Laboral',
            'cedula'         => '44445555',
            'email'          => 'j04lab@cendoj.gov.co',
            'password'       => bcrypt('password123'),
            'rol'            => '3',
            'cambiopassword' => 1,
        ]);

        $response = $this->actingAs($user)->post('/usuarios/solicitud/funcionarios/store', [
            'id_funcionario' => '123450987',
            'funcionario'    => 'MARIA FERNANDA RODRIGUEZ', // Nombre escrito libremente
            'tipo_solicitud' => 'SOPORTE USUARIO DOMINIO',
            'solicitud'      => 'Solicito desbloqueo de cuenta institucional y restablecimiento de contraseña.',
        ]);

        $response->assertSessionHas('message', 'Requerimiento Registrado!');

        $this->assertDatabaseHas('solicitud_usuario_soportes', [
            'id_funcionario' => '123450987',
            'funcionario'    => 'MARIA FERNANDA RODRIGUEZ',
            'tipo_solicitud' => 'SOPORTE USUARIO DOMINIO',
            'estado'         => 'ABIERTO',
        ]);
    }

    /**
     * 6. Almacenamiento de solicitud con formato adjunto
     */
    public function test_guardar_solicitud_con_archivo_adjunto(): void
    {
        Storage::fake('soportes');

        $user = User::create([
            'name'           => 'Juzgado 05',
            'lastname'       => 'Familia',
            'cedula'         => '55556666',
            'email'          => 'j05fam@cendoj.gov.co',
            'password'       => bcrypt('password123'),
            'rol'            => '3',
            'cambiopassword' => 1,
        ]);

        $archivoFake = UploadedFile::fake()->create('FormularioVPN.docx', 300);

        $response = $this->actingAs($user)->post('/usuarios/solicitud/funcionarios/store', [
            'id_funcionario' => '777888999',
            'funcionario'    => 'ANDRES FELIPE MORA',
            'tipo_solicitud' => 'VPN (USUARIO REMOTO)',
            'solicitud'      => 'Solicitud de conexión remota para trabajo en casa según formato adjunto.',
            'anexos'         => $archivoFake,
        ]);

        $response->assertSessionHas('message', 'Requerimiento Registrado!');

        $solicitudGuardada = SolicitudUsuarioSoporte::where('id_funcionario', '777888999')->first();
        $this->assertNotNull($solicitudGuardada);
        $this->assertNotNull($solicitudGuardada->anexo);
        $this->assertStringContainsString('VPN', $solicitudGuardada->anexo);
    }

    /**
     * 7. Creación de usuario de dominio con un solo documento (Resolución o Acta)
     */
    public function test_guardar_solicitud_creacion_usuario_dominio_con_un_solo_documento_acta(): void
    {
        Storage::fake('soportes');

        $user = User::create([
            'name'           => 'Juzgado 06',
            'lastname'       => 'Administrativo',
            'cedula'         => '66667777',
            'email'          => 'j06adm@cendoj.gov.co',
            'password'       => bcrypt('password123'),
            'rol'            => '3',
            'cambiopassword' => 1,
        ]);

        $actaFake = UploadedFile::fake()->create('ActaPosesion.pdf', 500, 'application/pdf');

        $response = $this->actingAs($user)->post('/usuarios/solicitud/funcionarios/store', [
            'id_funcionario'    => '99887766',
            'funcionario'       => 'LAURA PATRICIA DUQUE',
            'tipo_solicitud'    => 'CREACION USUARIO DOMINIO',
            'solicitud'         => 'Creación de usuario de red institucional para nueva empleada según acta de posesión adjunta.',
            'acta_nombramiento' => $actaFake,
        ]);

        $response->assertSessionHas('message', 'Requerimiento Registrado!');

        $solicitudGuardada = SolicitudUsuarioSoporte::where('id_funcionario', '99887766')->first();
        $this->assertNotNull($solicitudGuardada);
        $this->assertNotNull($solicitudGuardada->acta);
        $this->assertNotNull($solicitudGuardada->anexo);
        $this->assertStringContainsString('Acta', $solicitudGuardada->acta);
    }
}


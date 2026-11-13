<?php

namespace Tests\Feature;

use App\Models\Contador;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PublicPortalEnterpriseDesignTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (!Schema::hasTable('contador_visitas')) {
            Schema::create('contador_visitas', function (Blueprint $table) {
                $table->id();
                $table->integer('visitas')->default(1);
                $table->date('fecha_visita')->nullable();
                $table->string('user_visita')->nullable();
                $table->string('ip_visita')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('banners')) {
            Schema::create('banners', function (Blueprint $table) {
                $table->id();
                $table->string('bNombre')->nullable();
                $table->text('bDescripcion')->nullable();
                $table->string('bFoto')->nullable();
                $table->string('bextension')->nullable();
                $table->string('bLink')->nullable();
                $table->integer('bEstado')->default(1);
                $table->string('bCreador')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('noticias')) {
            Schema::create('noticias', function (Blueprint $table) {
                $table->id();
                $table->string('nNombre')->nullable();
                $table->text('nDescripcion')->nullable();
                $table->string('nLink')->nullable();
                $table->integer('nEstado')->default(1);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('especial')) {
            Schema::create('especial', function (Blueprint $table) {
                $table->id();
                $table->string('eTitulo')->nullable();
                $table->integer('eEstado')->default(1);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('notificaciones_popup')) {
            Schema::create('notificaciones_popup', function (Blueprint $table) {
                $table->id();
                $table->string('titulo', 200);
                $table->text('contenido')->nullable();
                $table->string('imagen')->nullable();
                $table->string('documento')->nullable();
                $table->string('documento_nombre_original')->nullable();
                $table->string('url_enlace')->nullable();
                $table->string('url_texto_boton', 80)->default('Más Información');
                $table->boolean('activo')->default(true);
                $table->boolean('mostrar_una_vez')->default(true);
                $table->unsignedInteger('version_envio')->default(1);
                $table->unsignedBigInteger('user_id')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('ciudades')) {
            Schema::create('ciudades', function (Blueprint $table) {
                $table->id();
                $table->string('nombreCiudad')->nullable();
                $table->string('codigoCiudad')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('despachos')) {
            Schema::create('despachos', function (Blueprint $table) {
                $table->id();
                $table->string('nombreDespacho')->nullable();
                $table->string('codCiudad')->nullable();
                $table->string('estado')->nullable();
                $table->string('atencion_virtual')->nullable();
                $table->string('sede')->nullable();
                $table->string('direccion')->nullable();
                $table->string('telefono')->nullable();
                $table->string('correoD')->nullable();
                $table->string('extension')->nullable();
                $table->string('circuito')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('comite_genero')) {
            Schema::create('comite_genero', function (Blueprint $table) {
                $table->id();
                $table->string('cgtitulo')->nullable();
                $table->string('cgdocumento')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('comite_genero_galeria')) {
            Schema::create('comite_genero_galeria', function (Blueprint $table) {
                $table->id();
                $table->string('cggImagen')->nullable();
                $table->string('cggTitulo')->nullable();
                $table->text('cggdescripcion')->nullable();
                $table->date('cggFecha')->nullable();
                $table->integer('cggEstado')->default(1);
                $table->string('cggCreador')->nullable();
                $table->string('cggModificador')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('comite_genero_enlaces')) {
            Schema::create('comite_genero_enlaces', function (Blueprint $table) {
                $table->id();
                $table->string('cgetitulo')->nullable();
                $table->text('cgedescripcion')->nullable();
                $table->string('cgelink')->nullable();
                $table->string('cgecreador')->nullable();
                $table->string('cgemodificador')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('seguridad_st')) {
            Schema::create('seguridad_st', function (Blueprint $table) {
                $table->id();
                $table->string('sst_titulo')->nullable();
                $table->string('sst_documento')->nullable();
                $table->string('sst_creador')->nullable();
                $table->string('sst_modificador')->nullable();
                $table->string('ubicacion')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('clasificados')) {
            Schema::create('clasificados', function (Blueprint $table) {
                $table->id();
                $table->string('categoria')->nullable();
                $table->string('producto')->nullable();
                $table->string('modelo')->nullable();
                $table->string('kilometraje')->nullable();
                $table->text('especificaciones')->nullable();
                $table->text('caracteristicas')->nullable();
                $table->string('contacto_telefono')->nullable();
                $table->string('contacto_correo')->nullable();
                $table->string('foto_1')->nullable();
                $table->string('foto_2')->nullable();
                $table->string('foto_3')->nullable();
                $table->string('ip_publicacion')->nullable();
                $table->date('fecha_eliminacion')->nullable();
                $table->unsignedBigInteger('id_despacho')->nullable();
                $table->timestamps();
            });
        }

        if (!Contador::where('user_visita', 'GLOBAL')->exists()) {
            Contador::create([
                'user_visita'  => 'GLOBAL',
                'visitas'      => 1,
                'fecha_visita' => date('Y-m-d'),
            ]);
        }
    }

    /**
     * Prueba que el index principal responda 200 y no contenga degradados en sus estilos.
     */
    public function test_index_principal_renders_correctly_without_gradients(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertViewIs('principal');
        $response->assertSee('Dirección Seccional de Administración Judicial');
        $response->assertSee('Consejo Superior de la Judicatura');
        $this->assertStringNotContainsString('radial-gradient', $response->getContent());
        $this->assertStringNotContainsString('linear-gradient', $response->getContent());
    }

    /**
     * Prueba que el Directorio Telefónico responda 200, extienda el layout y no contenga degradados.
     */
    public function test_directorio_renders_correctly(): void
    {
        $response = $this->get('/directorio');
        $response->assertStatus(200);
        $response->assertViewIs('directorio');
        $response->assertSee('Directorio Telefónico');
        $response->assertSee('table9');
        $this->assertStringNotContainsString('linear-gradient', $response->getContent());
    }

    /**
     * Prueba que el Comité de Género responda 200 y no contenga degradados.
     */
    public function test_comite_genero_renders_correctly(): void
    {
        $response = $this->get('/comite_genero');
        $response->assertStatus(200);
        $response->assertViewIs('comite_genero');
        $response->assertSee('Comité de Género');
        $this->assertStringNotContainsString('linear-gradient', $response->getContent());
    }

    /**
     * Prueba que la Galería del Comité de Género responda 200.
     */
    public function test_comite_genero_galeria_renders_correctly(): void
    {
        $response = $this->get('/comite_genero_galeria');
        $response->assertStatus(200);
        $response->assertViewIs('comitegenerogaleria');
        $response->assertSee('Galería');
        $this->assertStringNotContainsString('linear-gradient', $response->getContent());
    }

    /**
     * Prueba que el Acortador de URLs responda 200 y no contenga degradados.
     */
    public function test_acortador_url_renders_correctly(): void
    {
        $response = $this->get('/acortador/url');
        $response->assertStatus(200);
        $response->assertViewIs('Acortador.welcome');
        $response->assertSee('Acortador de Enlaces Institucionales');
        $this->assertStringNotContainsString('linear-gradient', $response->getContent());
    }

    /**
     * Prueba que el Generador QR responda 200 y no contenga degradados.
     */
    public function test_sirisqrcode_renders_correctly(): void
    {
        $response = $this->get('/sirisqrcode');
        $response->assertStatus(200);
        $response->assertViewIs('Qr.form');
        $response->assertSee('Generador de Códigos QR Institucional');
        $this->assertStringNotContainsString('linear-gradient', $response->getContent());
    }

    /**
     * Prueba que la herramienta de Corrección y Normalización de Texto responda 200.
     */
    public function test_correccion_texto_renders_correctly(): void
    {
        $response = $this->get('/correccion/texto');
        $response->assertStatus(200);
        $response->assertViewIs('servicio.correccion.texto');
        $response->assertSee('Normalizador & Limpiador de Texto', false);
        $response->assertSee('w-full');
        $response->assertSee('max-w-none');
        $this->assertStringNotContainsString('linear-gradient', $response->getContent());
    }

    /**
     * Prueba que la Ventanilla Digital responda 200.
     */
    public function test_ventanilla_digital_renders_correctly(): void
    {
        $response = $this->get('/ventanilla/digital');
        $response->assertStatus(200);
        $response->assertViewIs('externo.VentanillaDigital.Index');
        $response->assertSee('Ventanilla Judicial Electrónica');
        $this->assertStringNotContainsString('linear-gradient', $response->getContent());
    }

    /**
     * Prueba que Seguridad y Salud en el Trabajo responda 200.
     */
    public function test_sst_renders_correctly(): void
    {
        $response = $this->get('/seguridad_y_salud_en_el_trabajo');
        $response->assertStatus(200);
        $response->assertViewIs('sst');
        $response->assertSee('Seguridad y Salud en el Trabajo');
        $this->assertStringNotContainsString('linear-gradient', $response->getContent());
    }

    /**
     * Prueba que la Certificación de Recursos Humanos responda 200.
     */
    public function test_certificacion_rh_renders_correctly(): void
    {
        $response = $this->get('/recursos/humanos/certificacion/');
        $response->assertStatus(200);
        $response->assertViewIs('RecursosHumanos.form');
        $response->assertSee('Solicitud de Certificación Laboral');
        $this->assertStringNotContainsString('linear-gradient', $response->getContent());
    }

    /**
     * Prueba que Clasificados responda 200 cuando se accede con la IP autorizada.
     */
    public function test_clasificados_renders_with_authorized_ip(): void
    {
        $response = $this->withServerVariables(['REMOTE_ADDR' => '190.217.19.164'])->get('/clasificados');
        $response->assertStatus(200);
        $response->assertViewIs('clasificados');
        $response->assertSee('Clasificados Seccionales');
        $this->assertStringNotContainsString('linear-gradient', $response->getContent());
    }

    /**
     * Prueba que el pop-up institucional tenga z-index máximo (2147483647) para quedar encima de todo
     * y que al estar marcado como visto mediante cookie no se vuelva a programar para abrirse.
     */
    public function test_popup_has_highest_z_index_and_cookie_persistence(): void
    {
        \App\Models\NotificacionPopup::query()->delete();
        $popup = \App\Models\NotificacionPopup::create([
            'titulo'          => 'Comunicado Máxima Prioridad',
            'contenido'       => 'Contenido de prueba importante',
            'activo'          => true,
            'version_envio'   => 1,
            'mostrar_una_vez' => true,
        ]);

        // Sin cookie de visto: el pop-up se incluye y tiene z-index máximo
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Comunicado Máxima Prioridad');
        $response->assertSee('2147483647');
        $response->assertSee('marcarVistoYCerrarModalGlobal');

        // Con cookie que indica que ya fue marcado como visto por el usuario:
        // El servidor NO debe pasar el pop-up inicial activo en JS
        $cookieKey = 'popup_visto_' . $popup->id . '_v' . $popup->version_envio;
        $responseVisto = $this->withCookies([$cookieKey => 'true'])->get('/');
        $responseVisto->assertStatus(200);
        $this->assertStringContainsString('const popupInicial = null;', $responseVisto->getContent());
    }

    /**
     * Prueba que el Directorio muestre correctamente los despachos activos con su ciudad
     * y excluya los inactivos.
     */
    public function test_directorio_shows_active_despachos_with_city(): void
    {
        \Illuminate\Support\Facades\DB::table('despachos')->delete();
        \Illuminate\Support\Facades\DB::table('ciudades')->delete();

        \Illuminate\Support\Facades\DB::table('ciudades')->insert([
            ['codigoCiudad' => '76001', 'nombreCiudad' => 'CALI'],
            ['codigoCiudad' => '76111', 'nombreCiudad' => 'BUGA'],
        ]);

        \Illuminate\Support\Facades\DB::table('despachos')->insert([
            [
                'nombreDespacho'   => 'JUZGADO 1 CIVIL MUNICIPAL DE CALI',
                'codCiudad'        => '76001',
                'estado'           => null,
                'atencion_virtual' => 'https://audiencias.ejemplo.gov.co/1',
                'sede'             => 'PALACIO DE JUSTICIA',
                'direccion'        => 'CARRERA 10 # 12-15',
                'telefono'         => '6028986868',
                'correoD'          => 'j01cmpalcali@cendoj.ramajudicial.gov.co',
                'extension'        => '1001',
                'circuito'         => 'CALI',
            ],
            [
                'nombreDespacho'   => 'JUZGADO 2 PENAL DEL CIRCUITO DE BUGA',
                'codCiudad'        => '76111',
                'estado'           => 'Activo',
                'atencion_virtual' => null,
                'sede'             => 'SEDE CENTRAL BUGA',
                'direccion'        => 'CALLE 7 # 14-04',
                'telefono'         => '6028986870',
                'correoD'          => 'j02pctobuga@cendoj.ramajudicial.gov.co',
                'extension'        => '2002',
                'circuito'         => 'BUGA',
            ],
            [
                'nombreDespacho'   => 'JUZGADO INACTIVO DE PRUEBA',
                'codCiudad'        => '76001',
                'estado'           => 'Inactivo',
                'atencion_virtual' => null,
                'sede'             => 'N/A',
                'direccion'        => 'N/A',
                'telefono'         => '0000',
                'correoD'          => 'inactivo@cendoj.ramajudicial.gov.co',
                'extension'        => '000',
                'circuito'         => 'CALI',
            ],
        ]);

        $despachos = \App\Models\Despacho::despachoIndex();
        $this->assertCount(2, $despachos);

        $response = $this->get('/directorio');
        $response->assertStatus(200);
        $response->assertSee('JUZGADO 1 CIVIL MUNICIPAL DE CALI');
        $response->assertSee('JUZGADO 2 PENAL DEL CIRCUITO DE BUGA');
        $response->assertSee('CALI');
        $response->assertSee('BUGA');
        $response->assertSee('6028986868');
        $response->assertSee('j01cmpalcali@cendoj.ramajudicial.gov.co');
        $response->assertDontSee('JUZGADO INACTIVO DE PRUEBA');
    }

    /**
     * Prueba que el navbar contenga el enlace a Acuerdos y Circulares y el botón simétrico de login.
     */
    public function test_navbar_contains_acuerdos_y_circulares_and_symmetrical_login_button(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('/acuerdos_y_circulares');
        $response->assertSee('Acuerdos y Circulares');
        $response->assertSee('btn-login-siris');
        $response->assertSee('bi-person-circle');
    }

    /**
     * Prueba que el pie de página muestre el contador de visitas diario y total
     * incluso en vistas que no reciben las variables desde el controlador.
     */
    public function test_footer_displays_visits_counter_even_without_controller_vars(): void
    {
        $response = $this->get('/correccion/texto');
        $response->assertStatus(200);
        $response->assertSee('Visitas Hoy');
        $response->assertSee('Visitas Totales');
        $response->assertSee('font-scaler-group');
    }
}

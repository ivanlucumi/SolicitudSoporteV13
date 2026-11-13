<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class LoginEnterpriseDesignTest extends TestCase
{
    /**
     * Verifica que la vista de login contenga los dos paneles interactivos
     * (Login y Recuperar Contraseña) con sus formularios, tokens CSRF y sin degradados.
     */
    public function test_login_view_has_dual_panel_architecture_and_no_gradients(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);

        $content = $response->getContent();

        // 1. Debe contener los elementos interactivos del switcher
        $this->assertStringContainsString('id="tabLogin"', $content);
        $this->assertStringContainsString('id="tabReset"', $content);
        $this->assertStringContainsString('id="paneLogin"', $content);
        $this->assertStringContainsString('id="paneReset"', $content);

        // 2. Debe contener ambos formularios funcionales con sus rutas relativas seguras
        $this->assertStringContainsString('id="formLogin"', $content);
        $this->assertStringContainsString('action="' . route('login', [], false) . '"', $content);
        $this->assertStringContainsString('id="formResetPassword"', $content);
        $this->assertStringContainsString('action="' . route('password.email', [], false) . '"', $content);

        // 3. Debe incluir los campos clave de login
        $this->assertStringContainsString('id="email"', $content);
        $this->assertStringContainsString('id="password"', $content);
        $this->assertStringContainsString('id="togglePassword"', $content);
        $this->assertStringContainsString('id="captcha"', $content);
        $this->assertStringContainsString('id="reloadCaptcha"', $content);

        // 4. Debe incluir los campos clave de recuperación
        $this->assertStringContainsString('id="reset_email"', $content);
        $this->assertStringContainsString('id="reset_captcha"', $content);
        $this->assertStringContainsString('id="reloadCaptchaReset"', $content);
        $this->assertStringContainsString('id="btnBackToLogin"', $content);

        // 5. Restricción enterprise: NO DEGRADADOS (cero linear-gradient / radial-gradient)
        $this->assertStringNotContainsString('linear-gradient', $content);
        $this->assertStringNotContainsString('radial-gradient', $content);
    }

    /**
     * Verifica que la vista independiente de password.request también renderice
     * con estilo institucional y sin degradados.
     */
    public function test_password_request_view_renders_cleanly_without_gradients(): void
    {
        $response = $this->get('/password/reset');

        $response->assertStatus(200);

        $content = $response->getContent();

        $this->assertStringContainsString('id="formResetPassword"', $content);
        $this->assertStringContainsString('action="' . route('password.email', [], false) . '"', $content);
        $this->assertStringContainsString(route('login'), $content);
        $this->assertStringNotContainsString('linear-gradient', $content);
        $this->assertStringNotContainsString('radial-gradient', $content);
    }
}


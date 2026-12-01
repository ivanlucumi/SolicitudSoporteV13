<?php

namespace Tests\Unit;

use App\Rules\RecaptchaV3;
use App\Services\RecaptchaV3Service;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class RecaptchaV3Test extends TestCase
{
    public function test_render_method_and_blade_directive_output_recaptcha_v3_markup(): void
    {
        config([
            'services.recaptcha_v3.site_key' => 'test-site-key-v3',
            'services.recaptcha_v3.enabled' => true,
        ]);

        $htmlFromMethod = RecaptchaV3Service::render('login', 'formLogin');
        $this->assertStringContainsString('name="g-recaptcha-response"', $htmlFromMethod);
        $this->assertStringContainsString('data-action="login"', $htmlFromMethod);
        $this->assertStringContainsString('data-form-id="formLogin"', $htmlFromMethod);
        $this->assertStringContainsString('Google reCAPTCHA v3', $htmlFromMethod);

        $htmlFromDirective = Blade::render("@recaptchaV3('pqrsdf')");
        $this->assertStringContainsString('data-action="pqrsdf"', $htmlFromDirective);
    }

    public function test_service_verifies_valid_token_and_rejects_low_score_or_invalid_action(): void
    {
        config([
            'services.recaptcha_v3.site_key' => 'site-key',
            'services.recaptcha_v3.secret_key' => 'secret-key',
            'services.recaptcha_v3.min_score' => 0.5,
            'services.recaptcha_v3.enabled' => true,
        ]);

        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::sequence()
                ->push(['success' => true, 'score' => 0.9, 'action' => 'login'], 200)
                ->push(['success' => true, 'score' => 0.2, 'action' => 'login'], 200)
                ->push(['success' => true, 'score' => 0.9, 'action' => 'other_action'], 200),
        ]);

        $service = app(RecaptchaV3Service::class);

        $ok = $service->verify('valid-token', 'login', '127.0.0.1');
        $this->assertTrue($ok['success']);
        $this->assertSame(0.9, $ok['score']);

        $lowScore = $service->verify('low-score-token', 'login', '127.0.0.1');
        $this->assertFalse($lowScore['success']);

        $wrongAction = $service->verify('wrong-action-token', 'login', '127.0.0.1');
        $this->assertFalse($wrongAction['success']);
    }

    public function test_captcha_validator_and_rule_delegate_to_recaptcha_v3(): void
    {
        config([
            'services.recaptcha_v3.secret_key' => 'secret-key',
            'services.recaptcha_v3.min_score' => 0.5,
            'services.recaptcha_v3.enabled' => true,
        ]);

        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response([
                'success' => true,
                'score' => 0.8,
                'action' => 'submit',
            ], 200),
        ]);

        $validator = Validator::make(
            ['captcha' => 'token-valido'],
            ['captcha' => 'required|captcha']
        );
        $this->assertFalse($validator->fails());

        $ruleValidator = Validator::make(
            ['g-recaptcha-response' => 'token-valido'],
            ['g-recaptcha-response' => ['required', new RecaptchaV3('submit')]]
        );
        $this->assertFalse($ruleValidator->fails());
    }

    public function test_local_or_disabled_mode_bypasses_recaptcha_cleanly(): void
    {
        config([
            'services.recaptcha_v3.enabled' => false,
            'services.recaptcha_v3.site_key' => '',
        ]);

        $this->assertFalse(RecaptchaV3Service::isEnabled());

        $html = RecaptchaV3Service::render('login', 'formLogin');
        $this->assertStringContainsString('value="local-bypass"', $html);
        $this->assertStringContainsString('reCAPTCHA v3 inactivo', $html);

        $result = app(RecaptchaV3Service::class)->verify('local-bypass', 'login', '127.0.0.1');
        $this->assertTrue($result['success']);
    }
}

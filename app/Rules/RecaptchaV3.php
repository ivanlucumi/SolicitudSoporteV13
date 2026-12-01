<?php

namespace App\Rules;

use App\Services\RecaptchaV3Service;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class RecaptchaV3 implements ValidationRule
{
    public function __construct(protected ?string $action = null)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $result = app(RecaptchaV3Service::class)->verify(
            is_string($value) ? $value : null,
            $this->action,
            request()?->ip()
        );

        if (!$result['success']) {
            $fail($result['error'] ?? 'La verificación de seguridad reCAPTCHA v3 falló. Inténtelo nuevamente.');
        }
    }
}

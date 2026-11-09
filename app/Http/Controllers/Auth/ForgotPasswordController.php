<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    use SendsPasswordResetEmails;

    /**
     * Send a reset link to the given user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function sendResetLinkEmail(Request $request)
    {
        // Rate limiting logic
        $key = 'password-reset-'.$request->ip();
        
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            $minutes = ceil($seconds / 60);
            return back()->with('error_swal', 'Has superado el límite de intentos. Por favor, intenta de nuevo en ' . $minutes . ' minutos.');
        }

        if (!$request->filled('captcha') && $request->filled('g-recaptcha-response')) {
            $request->merge(['captcha' => $request->input('g-recaptcha-response')]);
        }

        // Validación de correo y captcha
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'captcha' => 'required|captcha',
        ], [
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Debe ingresar un correo electrónico válido.',
            'email.exists' => 'No encontramos ningún usuario con ese correo electrónico registrado.',
            'captcha.required' => 'El código de seguridad (Captcha) es obligatorio.',
            'captcha.captcha' => 'El código de seguridad es incorrecto o ha caducado. Inténtelo de nuevo.',
        ]);

        // Hit the rate limiter. We set the decay to 10 minutes (600 seconds)
        RateLimiter::hit($key, 600);

        // We will send the password reset link to this user. Once we have attempted
        // to send the link, we will examine the response then see the message we
        // need to show to the user. Finally, we'll send out a proper response.
        $response = $this->broker()->sendResetLink(
            $this->credentials($request)
        );

        return $response == Password::RESET_LINK_SENT
                    ? back()
                        ->with('status', '¡El enlace de recuperación ha sido enviado exitosamente a su correo electrónico!')
                        ->with('success_swal', 'El enlace de recuperación ha sido enviado exitosamente al correo: ' . $request->email)
                    : back()
                        ->withErrors(['email' => trans($response)])
                        ->with('error_swal', trans($response));
    }
}

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Support\AuthDiagnosticLogger;
use App\Support\RoleHome;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Muestra el formulario de inicio de sesión con prevención de caché (anti-bfcache)
     * e imagen de captcha generada inline (data URI) para eliminar condiciones de carrera en móviles.
     */
    public function showLoginForm(Request $request)
    {
        AuthDiagnosticLogger::logPageView($request, 'login');

        // Genera el captcha sincronizado en la misma sesión HTTP sin peticiones secundarias
        $captchaData = app('captcha')->create('default', true);
        $captchaImage = $captchaData['img'] ?? null;

        return response()
            ->view('auth.login', ['captchaImage' => $captchaImage])
            ->header('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Fri, 01 Jan 1990 00:00:00 GMT');
    }

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    public function redirectTo()
    {
        $user = auth()->user();
        if ($user) {
            return RoleHome::pathFor($user->rol);
        }

        return 'administrador/';
    }

    protected function authenticated(Request $request, $user)
    {
        if ($request->hasSession()) {
            $request->session()->forget('url.intended');
        }

        if (RoleHome::requiresPasswordChange($user)) {
            return redirect(RoleHome::changePasswordPath());
        }

        return redirect(RoleHome::pathFor($user->rol));
    }

    /**
     * Intenta autenticar al usuario soportando tanto Laravel 13 como Laravel 8.5 y formatos legados.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    protected function attemptLogin(Request $request)
    {
        $normalizedEmail = trim((string) $request->input($this->username(), ''));
        $plainPassword = (string) $request->input('password', '');
        $remember = $request->boolean('remember');

        if ($normalizedEmail === '' || $plainPassword === '') {
            return false;
        }

        // 1. Intento nativo de Laravel (Bcrypt cost 12 o cost 10)
        try {
            $loggedIn = $this->guard()->attempt(
                [$this->username() => $normalizedEmail, 'password' => $plainPassword],
                $remember
            );

            if ($loggedIn) {
                return true;
            }
        } catch (\Throwable $e) {
            // Si la contraseña almacenada en la base de datos no es de formato Bcrypt
            // (p. ej. MD5, SHA1, SHA256, texto plano o formato heredado),
            // capturamos la excepción para continuar con la verificación de contingencia.
        }

        // 2. Compatibilidad cruzada con checkPassword, correos duplicados o espacios/mayúsculas
        $candidates = \App\Models\User::query()
            ->where('email', $normalizedEmail)
            ->get();

        if ($candidates->isEmpty()) {
            $lowerEmail = mb_strtolower($normalizedEmail, 'UTF-8');
            $candidates = \App\Models\User::query()
                ->whereRaw('LOWER(TRIM(email)) = ?', [$lowerEmail])
                ->get();
        }

        foreach ($candidates as $user) {
            if (method_exists($user, 'checkPassword') && $user->checkPassword($plainPassword)) {
                $this->guard()->login($user, $remember);

                return true;
            }
        }

        return false;
    }

    /**
     * Valida las credenciales y el captcha registrando anomalías diagnósticas.
     */
    protected function validateLogin(Request $request)
    {
        if (!$request->filled('captcha') && $request->filled('g-recaptcha-response')) {
            $request->merge(['captcha' => $request->input('g-recaptcha-response')]);
        }

        try {
            $this->validate($request, [
                $this->username() => 'required|string',
                'password' => 'required|string',
                'captcha' => 'required|captcha',
            ], [
                'captcha.required' => 'El código de seguridad (Captcha) es obligatorio.',
                'captcha.captcha' => 'El código de seguridad es incorrecto o ha caducado. Inténtelo de nuevo.',
            ]);
        } catch (ValidationException $e) {
            AuthDiagnosticLogger::logValidationFailure($request, array_keys($e->errors()));
            throw $e;
        }
    }

    /**
     * Envía la respuesta de login exitoso con regeneración de sesión y log de auditoría.
     */
    protected function sendLoginResponse(Request $request)
    {
        $request->session()->regenerate();

        $this->clearLoginAttempts($request);

        $user = $this->guard()->user();
        $target = RoleHome::requiresPasswordChange($user)
            ? RoleHome::changePasswordPath()
            : RoleHome::pathFor($user->rol);

        AuthDiagnosticLogger::logAttemptSuccess($request, $user, $target);

        if ($response = $this->authenticated($request, $user)) {
            return $response;
        }

        return $request->wantsJson()
            ? new \Illuminate\Http\JsonResponse([], 204)
            : redirect()->intended($this->redirectPath());
    }

    /**
     * Envía respuesta de error al fallar credenciales con log diagnóstico.
     */
    protected function sendFailedLoginResponse(Request $request)
    {
        AuthDiagnosticLogger::logAttemptFailure(
            $request,
            $request->input($this->username()),
            'invalid_credentials'
        );

        throw ValidationException::withMessages([
            $this->username() => [trans('auth.failed')],
        ]);
    }

    /**
     * Cierre de sesión seguro con invalidación de sesión y regeneración de token CSRF.
     */
    public function logout(Request $request)
    {
        $userId = auth()->id();
        // No rotar users.remember_token en BD compartida para no invalidar sesiones activas de Laravel 8.5
        $this->guard()->logoutCurrentDevice();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        AuthDiagnosticLogger::logLogout($request, $userId);

        return redirect(property_exists($this, 'redirectAfterLogout') ? $this->redirectAfterLogout : '/');
    }
}


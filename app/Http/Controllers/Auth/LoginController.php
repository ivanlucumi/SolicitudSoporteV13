<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Support\RoleHome;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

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
        // 1. Intento nativo de Laravel (Bcrypt cost 12 o cost 10)
        $loggedIn = $this->guard()->attempt(
            $this->credentials($request), $request->boolean('remember')
        );

        if ($loggedIn) {
            return true;
        }

        // 2. Compatibilidad cruzada con checkPassword en el modelo User
        $credentials = $this->credentials($request);
        $email = $credentials['email'] ?? null;
        $plainPassword = $credentials['password'] ?? null;

        if ($email && $plainPassword) {
            $user = \App\Models\User::where('email', $email)->first();
            if ($user && method_exists($user, 'checkPassword') && $user->checkPassword($plainPassword)) {
                $this->guard()->login($user, $request->boolean('remember'));
                return true;
            }
        }

        return false;
    }

    protected function validateLogin(Request $request)
    {
        //dd($request->all());
    $this->validate($request, [
    //'g-recaptcha-response' => 'required|captcha',
        //$this->loginUsername() => 'required', 'pass' => 'required','g-recaptcha-response' => 'required|captcha',
    ]);
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }


     public function logout(){    
        
         auth()->logout();

        return redirect(property_exists($this, 'redirectAfterLogout') ? $this->redirectAfterLogout : '/');
        
    }
}

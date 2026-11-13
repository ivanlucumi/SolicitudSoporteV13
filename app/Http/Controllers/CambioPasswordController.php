<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Response;
use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use App\Support\RoleHome;

class CambioPasswordController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function showChangePasswordForm()
    {
        return view('auth.changepassword');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current-password' => 'required',
            'new-password'     => 'required|string|min:10|confirmed',
        ], [
            'current-password.required' => 'Debe ingresar su contraseña actual o provisional.',
            'new-password.required'     => 'Debe ingresar una nueva contraseña.',
            'new-password.min'          => 'La nueva contraseña debe tener como mínimo 10 caracteres.',
            'new-password.confirmed'    => 'La confirmación de la nueva contraseña no coincide.',
        ]);

        $user = \App\Models\User::find(Auth::id()) ?: auth()->user();

        $currentPasswordRaw = (string) $request->input('current-password');
        $currentPasswordTrim = trim($currentPasswordRaw);
        $newPassword = (string) $request->input('new-password');

        // Validar complejidad obligatoria: Mayúscula, Minúscula, Número y Carácter Especial
        if (!preg_match('/[A-Z]/', $newPassword)) {
            return redirect()->back()
                ->withInput($request->except(['new-password', 'new-password_confirmation']))
                ->with('error', 'La nueva contraseña debe incluir al menos una letra mayúscula (A-Z).');
        }

        if (!preg_match('/[a-z]/', $newPassword)) {
            return redirect()->back()
                ->withInput($request->except(['new-password', 'new-password_confirmation']))
                ->with('error', 'La nueva contraseña debe incluir al menos una letra minúscula (a-z).');
        }

        if (!preg_match('/[0-9]/', $newPassword)) {
            return redirect()->back()
                ->withInput($request->except(['new-password', 'new-password_confirmation']))
                ->with('error', 'La nueva contraseña debe incluir al menos un número (0-9).');
        }

        if (!preg_match('/[^A-Za-z0-9]/', $newPassword)) {
            return redirect()->back()
                ->withInput($request->except(['new-password', 'new-password_confirmation']))
                ->with('error', 'La nueva contraseña debe incluir al menos un carácter especial (ej. @, #, $, %, *, _, -, .).');
        }

        // Validar contraseña actual compatible con Laravel 8.5 y Laravel 13
        $isValidCurrent = false;

        if ($user && method_exists($user, 'checkPassword')) {
            $isValidCurrent = $user->checkPassword($currentPasswordTrim) || $user->checkPassword($currentPasswordRaw);
        }

        if (!$isValidCurrent && $user) {
            try {
                $isValidCurrent = Hash::check($currentPasswordTrim, $user->password)
                               || Hash::check($currentPasswordRaw, $user->password);
            } catch (\Throwable $e) {
                // Si la contraseña no es Bcrypt, Hash::check puede lanzar excepción; se captura de forma segura
            }
        }

        if (!$isValidCurrent) {
            return redirect()->back()
                ->withInput($request->except(['current-password', 'new-password', 'new-password_confirmation']))
                ->with("error", "Su contraseña actual no coincide con la registrada en el sistema. Verifique e intente nuevamente.");
        }

        if (strcmp($currentPasswordTrim, $newPassword) === 0 || strcmp($currentPasswordRaw, $newPassword) === 0) {
            return redirect()->back()
                ->withInput($request->except(['new-password', 'new-password_confirmation']))
                ->with("error", "La nueva contraseña no puede ser igual a su contraseña actual. Por favor, elija una contraseña diferente.");
        }

        // Asignar nueva contraseña: setPasswordAttribute aplica Hash::make($password) una sola vez
        $user->password = $newPassword;
        $user->cambiopassword = 1;
        $user->save();

        // Redirigir a la vista correspondiente según el rol del usuario (RoleHome)
        $destination = RoleHome::pathFor($user->rol);

        return redirect($destination)->with("success", "¡Contraseña actualizada correctamente!");
    }
}

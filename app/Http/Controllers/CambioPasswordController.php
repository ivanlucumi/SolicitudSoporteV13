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
        $validatedData = $request->validate([
            'current-password' => 'required',
            'new-password'     => 'required|string|min:6|confirmed',
        ], [
            'new-password.min'       => 'La nueva contraseña debe tener al menos 6 caracteres.',
            'new-password.confirmed' => 'La confirmación de la nueva contraseña no coincide.',
        ]);

        $user = auth()->user();

        // Validar contraseña actual compatible con Laravel 8.5 y Laravel 13
        $isValidCurrent = method_exists($user, 'checkPassword')
            ? $user->checkPassword($request->get('current-password'))
            : Hash::check($request->get('current-password'), $user->password);

        if (!$isValidCurrent) {
            return redirect()->back()->with("error", "Su contraseña actual no coincide con la registrada en el sistema. Inténtalo de nuevo.");
        }

        if (strcmp($request->get('current-password'), $request->get('new-password')) == 0) {
            return redirect()->back()->with("error", "La nueva contraseña no puede ser igual a su contraseña actual. Por favor, elija una contraseña diferente.");
        }

        // Asignar nueva contraseña: setPasswordAttribute aplica Hash::make($password) una sola vez
        $user->password = $request->get('new-password');
        $user->cambiopassword = 1;
        $user->save();

        // Redirigir a la vista correspondiente según el rol del usuario (RoleHome)
        $destination = RoleHome::pathFor($user->rol);

        return redirect($destination)->with("success", "¡Contraseña actualizada correctamente!");
    }
}

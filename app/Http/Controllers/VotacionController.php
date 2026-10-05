<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empleado;
use App\Models\VotacionCandidato;
use App\Models\VotacionVoto;
use Illuminate\Support\Facades\Session;

class VotacionController extends Controller
{
    private $codigos_permitidos = [
        '127760013333001', '127760013333002', '127760013333003', '127760013331004', 
        '127760013333005', '127760013333006', '127760013333007', '127760013333008', 
        '127760013333009', '127760013331010', '127760013333011', '127760013333012', 
        '127760013331013', '127760013333014', '127760013333015', '127760013331016', 
        '127760013333017', '127760013331018', '127760013331019', '127760013331020', 
        '127760013331021', '127760013333801', '127761093331001', '127761093333002', 
        '127761113331001', '127761113331002', '127761113331003', '127761113331004', 
        '127761473331001', '127761473340002', '127761473333003', '127761473333004', 
        '127761473333005'
    ];

    // Muestra el formulario de login para la votación
    public function login()
    {
        return view('votacion.login');
    }

    // Valida las credenciales del empleado
    public function auth(Request $request)
    {
        $request->validate([
            'cedulaE' => 'required',
            'fecha_expedicion' => 'required|date'
        ]);

        $empleado = Empleado::where('cedulaE', $request->cedulaE)->first();

        if (!$empleado) {
            return redirect()->back()->with('error', 'El número de cédula no se encuentra registrado en el sistema de empleados.');
        }

        // Validar fecha de expedicion (ignorando horas si las hubiera en bd)
        $fecha_ingresada = date('Y-m-d', strtotime($request->fecha_expedicion));
        $fecha_bd = date('Y-m-d', strtotime($empleado->fecha_expedicion));

        if ($fecha_ingresada !== $fecha_bd) {
            return redirect()->back()->with('error', 'La fecha de expedición no coincide con nuestros registros.');
        }

        // Validar código de dependencia
        if (!in_array($empleado->cod_dependencia, $this->codigos_permitidos)) {
            return redirect()->back()->with('error', 'No se encuentra habilitado para votar. Su dependencia ('.$empleado->cod_dependencia.') no pertenece a los códigos autorizados.');
        }

        // Validar código de cargo
        if (trim($empleado->cod_cargo) !== '177000') {
            return redirect()->back()->with('error', 'No se encuentra habilitado para votar. Solo los empleados con código de cargo 177000 están autorizados.');
        }

        // Validar si ya votó
        $votoExistente = VotacionVoto::where('cedulaE', $empleado->cedulaE)->first();
        if ($votoExistente) {
            return redirect()->back()->with('error', 'Usted ya ha registrado su voto previamente. No se permite votar más de una vez.');
        }

        // Iniciar sesión de votación
        Session::put('votante_cedula', $empleado->cedulaE);
        Session::put('votante_nombre', $empleado->nameE . ' ' . $empleado->lastnameE);

        return redirect()->route('votacion.candidatos');
    }

    // Muestra la lista de candidatos a elegir
    public function candidatos()
    {
        if (!Session::has('votante_cedula')) {
            return redirect()->route('votacion.login')->with('error', 'Debe identificarse primero.');
        }

        // Re-verificar que no haya votado
        $votoExistente = VotacionVoto::where('cedulaE', Session::get('votante_cedula'))->first();
        if ($votoExistente) {
            Session::forget('votante_cedula');
            return redirect()->route('votacion.login')->with('error', 'Ya se ha registrado su voto.');
        }

        $candidatos = VotacionCandidato::withCount('votos')->get();
        return view('votacion.candidatos', compact('candidatos'));
    }

    // Guarda el voto
    public function votar(Request $request)
    {
        if (!Session::has('votante_cedula')) {
            return redirect()->route('votacion.login')->with('error', 'Sesión expirada.');
        }

        $request->validate([
            'candidato_id' => 'required|exists:votacion_candidatos,id'
        ]);

        $cedula = Session::get('votante_cedula');

        $votoExistente = VotacionVoto::where('cedulaE', $cedula)->first();
        if ($votoExistente) {
            Session::forget('votante_cedula');
            return redirect()->route('votacion.login')->with('error', 'Usted ya había votado.');
        }

        VotacionVoto::create([
            'cedulaE' => $cedula,
            'candidato_id' => $request->candidato_id
        ]);

        // Cerrar la sesión de votación
        Session::forget('votante_cedula');
        Session::forget('votante_nombre');

        return redirect()->route('votacion.login')->with('success', '¡Su voto ha sido registrado exitosamente! Gracias por participar.');
    }

    // Muestra los resultados (protegido por auth del sistema normal)
    public function resultados()
    {
        $resultados = VotacionCandidato::withCount('votos')->orderByDesc('votos_count')->get();
        $totalVotos = VotacionVoto::count();

        return view('votacion.resultados', compact('resultados', 'totalVotos'));
    }

    // Gestion de candidatos (admin)
    public function indexCandidatos()
    {
        $candidatos = VotacionCandidato::all();
        return view('votacion.admin_candidatos', compact('candidatos'));
    }

    public function storeCandidato(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'propuesta' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            // Guardar en el disco 'Votos' configurado por el usuario
            $path = $request->file('foto')->store('', 'Votos');
            $fotoPath = 'img/Votos/' . $path;
        }

        VotacionCandidato::create([
            'nombre' => $request->nombre,
            'propuesta' => $request->propuesta,
            'foto' => $fotoPath
        ]);

        return redirect()->back()->with('success', 'Candidato registrado correctamente.');
    }

    public function destroyCandidato($id)
    {
        $candidato = VotacionCandidato::findOrFail($id);
        if ($candidato->votos()->count() > 0) {
            return redirect()->back()->with('error', 'No se puede eliminar un candidato que ya tiene votos.');
        }
        $candidato->delete();
        return redirect()->back()->with('success', 'Candidato eliminado.');
    }
}

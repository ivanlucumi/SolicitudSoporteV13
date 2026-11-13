<?php

namespace App\Http\Controllers\Administrador;

use App\Http\Controllers\Controller;
use App\Models\NotificacionPopup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class NotificacionPopupController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('checarsesion');
        $this->middleware('administrador');
    }

    /**
     * Listado general de pop-ups y notificaciones de la raíz.
     */
    public function index()
    {
        $popups = NotificacionPopup::orderBy('id', 'desc')->paginate(15);
        $popupActivo = NotificacionPopup::where('activo', true)->first();

        return view('administrador.popups.index', compact('popups', 'popupActivo'));
    }

    /**
     * Formulario para crear un nuevo pop-up institucional.
     */
    public function create()
    {
        return view('administrador.popups.create');
    }

    /**
     * Almacenar un nuevo pop-up en base de datos y disco.
     */
    public function store(Request $request)
    {
        $request->validate([
            'titulo'           => 'required|string|max:200',
            'contenido'        => 'nullable|string|max:5000',
            'imagen'           => 'nullable|file|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'documento'        => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:15360',
            'url_enlace'       => 'nullable|url|max:255',
            'url_texto_boton'  => 'nullable|string|max:80',
        ], [
            'titulo.required' => 'El título de la notificación o comunicado es obligatorio.',
            'imagen.mimes'    => 'La imagen debe ser de tipo JPG, PNG, WEBP o GIF.',
            'imagen.max'      => 'La imagen no debe superar los 5 MB.',
            'documento.mimes' => 'El documento adjunto debe ser de tipo PDF, Word o Excel.',
            'documento.max'   => 'El documento adjunto no debe superar los 15 MB.',
            'url_enlace.url'  => 'Ingrese una URL válida (ej: https://ejemplo.com).',
        ]);

        $nombreImagen = null;
        if ($request->hasFile('imagen')) {
            $file = $request->file('imagen');
            $dirImagenes = public_path('uploads/popups/images');
            if (!File::exists($dirImagenes)) {
                File::makeDirectory($dirImagenes, 0775, true);
            }
            $extension = $file->getClientOriginalExtension() ?: 'png';
            $nombreImagen = 'popup_' . date('Ymd_His') . '_' . Str::random(8) . '.' . strtolower($extension);
            $file->move($dirImagenes, $nombreImagen);
        }

        $nombreDocumento = null;
        $nombreDocOriginal = null;
        if ($request->hasFile('documento')) {
            $file = $request->file('documento');
            $dirDocs = public_path('uploads/popups/documents');
            if (!File::exists($dirDocs)) {
                File::makeDirectory($dirDocs, 0775, true);
            }
            $nombreDocOriginal = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension() ?: 'pdf';
            $nombreDocumento = 'doc_' . date('Ymd_His') . '_' . Str::random(8) . '.' . strtolower($extension);
            $file->move($dirDocs, $nombreDocumento);
        }

        $activo = $request->boolean('activo', true);

        // Si se activa este pop-up, desactivar los anteriores para que solo 1 esté activo en la raíz
        if ($activo) {
            NotificacionPopup::where('activo', true)->update(['activo' => false]);
        }

        $popup = NotificacionPopup::create([
            'titulo'                    => trim($request->titulo),
            'contenido'                 => trim($request->contenido),
            'imagen'                    => $nombreImagen,
            'documento'                 => $nombreDocumento,
            'documento_nombre_original' => $nombreDocOriginal,
            'url_enlace'                => trim($request->url_enlace),
            'url_texto_boton'           => trim($request->url_texto_boton) ?: 'Más Información',
            'activo'                    => $activo,
            'mostrar_una_vez'           => $request->boolean('mostrar_una_vez', true),
            'user_id'                   => auth()->id(),
        ]);

        NotificacionPopup::limpiarCache();

        return redirect()->route('admin.popups.index')
            ->with('message', '¡Notificación Pop-up creada y configurada exitosamente!');
    }

    /**
     * Formulario de edición de pop-up.
     */
    public function edit($id)
    {
        $popup = NotificacionPopup::findOrFail($id);

        return view('administrador.popups.edit', compact('popup'));
    }

    /**
     * Actualizar pop-up existente.
     */
    public function update(Request $request, $id)
    {
        $popup = NotificacionPopup::findOrFail($id);

        $request->validate([
            'titulo'           => 'required|string|max:200',
            'contenido'        => 'nullable|string|max:5000',
            'imagen'           => 'nullable|file|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'documento'        => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:15360',
            'url_enlace'       => 'nullable|url|max:255',
            'url_texto_boton'  => 'nullable|string|max:80',
        ]);

        $nombreImagen = $popup->imagen;
        if ($request->hasFile('imagen')) {
            // Eliminar imagen anterior si existía
            if ($popup->imagen && File::exists(public_path('uploads/popups/images/' . $popup->imagen))) {
                @File::delete(public_path('uploads/popups/images/' . $popup->imagen));
            }
            $file = $request->file('imagen');
            $dirImagenes = public_path('uploads/popups/images');
            if (!File::exists($dirImagenes)) {
                File::makeDirectory($dirImagenes, 0775, true);
            }
            $extension = $file->getClientOriginalExtension() ?: 'png';
            $nombreImagen = 'popup_' . date('Ymd_His') . '_' . Str::random(8) . '.' . strtolower($extension);
            $file->move($dirImagenes, $nombreImagen);
        }

        $nombreDocumento = $popup->documento;
        $nombreDocOriginal = $popup->documento_nombre_original;
        if ($request->hasFile('documento')) {
            // Eliminar documento anterior si existía
            if ($popup->documento && File::exists(public_path('uploads/popups/documents/' . $popup->documento))) {
                @File::delete(public_path('uploads/popups/documents/' . $popup->documento));
            }
            $file = $request->file('documento');
            $dirDocs = public_path('uploads/popups/documents');
            if (!File::exists($dirDocs)) {
                File::makeDirectory($dirDocs, 0775, true);
            }
            $nombreDocOriginal = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension() ?: 'pdf';
            $nombreDocumento = 'doc_' . date('Ymd_His') . '_' . Str::random(8) . '.' . strtolower($extension);
            $file->move($dirDocs, $nombreDocumento);
        }

        $activo = $request->boolean('activo', false);

        if ($activo) {
            NotificacionPopup::where('id', '!=', $id)->where('activo', true)->update(['activo' => false]);
        }

        $updateData = [
            'titulo'                    => trim($request->titulo),
            'contenido'                 => trim($request->contenido),
            'imagen'                    => $nombreImagen,
            'documento'                 => $nombreDocumento,
            'documento_nombre_original' => $nombreDocOriginal,
            'url_enlace'                => trim($request->url_enlace),
            'url_texto_boton'           => trim($request->url_texto_boton) ?: 'Más Información',
            'activo'                    => $activo,
            'mostrar_una_vez'           => $request->boolean('mostrar_una_vez', true),
        ];

        if ($request->boolean('reenviar_a_todos', false)) {
            $updateData['version_envio'] = ((int) ($popup->version_envio ?: 1)) + 1;
        }

        $popup->update($updateData);

        NotificacionPopup::limpiarCache();

        return redirect()->route('admin.popups.index')
            ->with('message', '¡Notificación Pop-up actualizada exitosamente!');
    }

    /**
     * Reenviar una notificación inmediatamente a todos los usuarios en todas las rutas,
     * incrementando la versión de envío para que el pop-up se vuelva a mostrar
     * a todos los usuarios, incluso a quienes ya lo habían visto y cerrado.
     */
    public function reenviar(Request $request, $id)
    {
        $popup = NotificacionPopup::findOrFail($id);
        $popup->reenviar();

        $mensaje = "¡Notificación #{$popup->id} reenviada con éxito (Envío #{$popup->version_envio})! Se mostrará en tiempo real a todos los usuarios en todas las rutas.";

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success'       => true,
                'version_envio' => $popup->version_envio,
                'message'       => $mensaje,
            ]);
        }

        return redirect()->back()->with('message', $mensaje);
    }

    /**
     * Activar o desactivar rápidamente un pop-up con un solo clic.
     */
    public function toggleActivo(Request $request, $id)
    {
        $popup = NotificacionPopup::findOrFail($id);
        $nuevoEstado = !$popup->activo;

        if ($nuevoEstado) {
            // Desactivar todos los demás
            NotificacionPopup::where('activo', true)->update(['activo' => false]);
            $popup->activo = true;
            $popup->version_envio = ((int) ($popup->version_envio ?: 1)) + 1;
            $popup->save();
            $mensaje = "Notificación activada para la ruta raíz (Envío #{$popup->version_envio}).";
        } else {
            $popup->activo = false;
            $popup->save();
            $mensaje = 'Notificación desactivada.';
        }

        NotificacionPopup::limpiarCache();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'activo'  => $popup->activo,
                'message' => $mensaje,
            ]);
        }

        return redirect()->back()->with('message', $mensaje);
    }

    /**
     * Eliminar un pop-up y sus archivos físicos asociados.
     */
    public function destroy(Request $request, $id)
    {
        $popup = NotificacionPopup::findOrFail($id);

        if ($popup->imagen && File::exists(public_path('uploads/popups/images/' . $popup->imagen))) {
            @File::delete(public_path('uploads/popups/images/' . $popup->imagen));
        }

        if ($popup->documento && File::exists(public_path('uploads/popups/documents/' . $popup->documento))) {
            @File::delete(public_path('uploads/popups/documents/' . $popup->documento));
        }

        $popup->delete();
        NotificacionPopup::limpiarCache();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Notificación eliminada correctamente.'
            ]);
        }

        return redirect()->route('admin.popups.index')
            ->with('message', 'Notificación eliminada correctamente.');
    }
}


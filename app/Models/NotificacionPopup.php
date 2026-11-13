<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class NotificacionPopup extends Model
{
    use HasFactory;

    protected $table = 'notificaciones_popup';

    protected $fillable = [
        'titulo',
        'contenido',
        'imagen',
        'documento',
        'documento_nombre_original',
        'url_enlace',
        'url_texto_boton',
        'activo',
        'mostrar_una_vez',
        'version_envio',
        'user_id',
    ];

    protected $casts = [
        'activo'          => 'boolean',
        'mostrar_una_vez' => 'boolean',
        'version_envio'   => 'integer',
    ];

    /**
     * Incrementa la versión de envío para forzar una nueva notificación a todos
     * los usuarios en todas las rutas, incluso si ya la habían cerrado antes.
     */
    public function reenviar(): void
    {
        $this->version_envio = ((int) ($this->version_envio ?: 1)) + 1;
        $this->activo = true;
        $this->save();

        self::where('id', '!=', $this->id)->where('activo', true)->update(['activo' => false]);
        self::limpiarCache();
    }

    /**
     * Cache key para el pop-up activo en la ruta raíz.
     */
    public const CACHE_KEY = 'popup_activo_raiz';

    /**
     * Eventos del modelo para invalidación instantánea de caché.
     */
    protected static function booted(): void
    {
        static::saved(function (NotificacionPopup $popup) {
            static::limpiarCache();
        });

        static::deleted(function (NotificacionPopup $popup) {
            static::limpiarCache();
        });
    }

    /**
     * Obtiene el pop-up activo directamente desde la memoria caché
     * garantizando 0 ms de latencia en hosting compartido.
     */
    public static function obtenerActivo(): ?self
    {
        try {
            $cached = Cache::remember(self::CACHE_KEY, 3600, function () {
                $popup = self::where('activo', true)
                    ->orderBy('id', 'desc')
                    ->first();
                return $popup ?: '__SIN_POPUP__';
            });

            if ($cached === '__SIN_POPUP__' || !$cached instanceof self) {
                return null;
            }

            return $cached;
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Purga la caché inmediatamente para reflejar cambios en tiempo real.
     */
    public static function limpiarCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * URL pública de la imagen (con fallback seguro).
     */
    public function getUrlImagenAttribute(): ?string
    {
        if (empty($this->imagen)) {
            return null;
        }

        if (filter_var($this->imagen, FILTER_VALIDATE_URL)) {
            return $this->imagen;
        }

        if (file_exists(public_path('uploads/popups/images/' . $this->imagen))) {
            return asset('uploads/popups/images/' . $this->imagen);
        }

        return asset('storage/popups/images/' . $this->imagen);
    }

    /**
     * URL pública del documento adjunto (PDF, Word, etc.).
     */
    public function getUrlDocumentoAttribute(): ?string
    {
        if (empty($this->documento)) {
            return null;
        }

        if (filter_var($this->documento, FILTER_VALIDATE_URL)) {
            return $this->documento;
        }

        if (file_exists(public_path('uploads/popups/documents/' . $this->documento))) {
            return asset('uploads/popups/documents/' . $this->documento);
        }

        return asset('storage/popups/documents/' . $this->documento);
    }
}

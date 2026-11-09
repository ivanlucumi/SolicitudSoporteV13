<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class IngresoOficinaJudicialSolicitud extends Model
{
    protected $table = 'ingreso_britilana_solicitudes';

    protected $fillable = [
        'codigo_solicitud',
        'token_firma',
        'user_id',
        'cedula_usuario',
        'juzgado',
        'email_usuario',
        'sede',
        'fecha_ingreso',
        'cedula_empleado',
        'nombre_empleado',
        'personal_requerido',
        'estado',
        'control_ofj_user_id',
        'control_ofj_nombre',
        'guantes',
        'tapabocas',
        'escalera',
        'motivo_no_implementos',
        'hora_entrada',
        'firma_entrada',
        'fecha_registro_entrada',
        'hora_salida',
        'firma_salida',
        'fecha_registro_salida',
        'fecha_asignada_at',
        'fecha_asignada_por',
        'observaciones',
    ];

    protected static function booted()
    {
        static::creating(function ($solicitud) {
            if (empty($solicitud->token_firma)) {
                $solicitud->token_firma = \Illuminate\Support\Str::random(48);
            }
        });

        static::retrieved(function ($solicitud) {
            if (empty($solicitud->token_firma)) {
                $solicitud->token_firma = \Illuminate\Support\Str::random(48);
                $solicitud->saveQuietly();
            }
        });
    }

    public function getUrlFirmaAttribute()
    {
        if (empty($this->token_firma)) {
            $this->token_firma = \Illuminate\Support\Str::random(48);
            $this->saveQuietly();
        }
        return route('oficinajudicial.solicitudexpedientes.firmar', $this->token_firma);
    }

    /**
     * Valida si la solicitud corresponde a la fecha actual para permitir firmas.
     */
    public function esMismaFechaHoy(): bool
    {
        if (!$this->fecha_ingreso) {
            return false;
        }
        return Carbon::parse($this->fecha_ingreso)->toDateString() === Carbon::today()->toDateString();
    }

    /**
     * Valida si el proceso de firmas ya fue finalizado completamente.
     */
    public function firmasCompletadas(): bool
    {
        return $this->estado === 'FINALIZADO' || (!empty($this->firma_entrada) && !empty($this->firma_salida));
    }

    protected $casts = [
        'fecha_ingreso' => 'date',
        'fecha_asignada_at' => 'datetime',
        'fecha_registro_entrada' => 'datetime',
        'fecha_registro_salida' => 'datetime',
    ];

    public function expedientes()
    {
        return $this->hasMany(IngresoOficinaJudicialExpediente::class, 'solicitud_id')->orderBy('item', 'asc');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function controlOfjUser()
    {
        return $this->belongsTo(User::class, 'control_ofj_user_id');
    }

    /**
     * Verifica y actualiza solicitudes que no asistieron en la fecha indicada.
     */
    public static function verificarInasistenciasAutomaticas()
    {
        $hoy = Carbon::today()->toDateString();
        
        return self::where('estado', 'SOLICITADO')
            ->whereNotNull('fecha_ingreso')
            ->whereDate('fecha_ingreso', '<', $hoy)
            ->update([
                'estado' => 'NO_ASISTIO',
                'observaciones' => DB::raw("CONCAT(COALESCE(observaciones, ''), '\n[AUTOMÁTICO: No asistió en la fecha programada]')")
            ]);
    }

    /**
     * Generador de código único para la solicitud.
     */
    public static function generarCodigo()
    {
        $fecha = Carbon::now()->format('Ymd');
        $ultimo = self::whereDate('created_at', Carbon::today())->count() + 1;
        return 'EXPED-' . $fecha . '-' . str_pad($ultimo, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Badge visual del estado
     */
    public function getEstadoBadgeAttribute()
    {
        switch ($this->estado) {
            case 'SOLICITADO':
                if (empty($this->fecha_ingreso)) {
                    return '<span class="label label-warning" style="font-size: 12px; padding: 5px 10px; border-radius: 4px; background-color: #d97706;"><i class="fa fa-clock-o"></i> PENDIENTE ASIGNAR FECHA</span>';
                }
                return '<span class="label label-info" style="font-size: 12px; padding: 5px 10px; border-radius: 4px; background-color: #0284c7;"><i class="fa fa-calendar-check-o"></i> PROGRAMADO / PENDIENTE</span>';
            case 'EN_SALA':
                return '<span class="label label-primary" style="font-size: 12px; padding: 5px 10px; border-radius: 4px; background-color: #0ea5e9;"><i class="fa fa-sign-in"></i> EN SALA / INGRESÓ</span>';
            case 'FINALIZADO':
                return '<span class="label label-success" style="font-size: 12px; padding: 5px 10px; border-radius: 4px; background-color: #16a34a;"><i class="fa fa-check-circle"></i> FINALIZADO / SALIÓ</span>';
            case 'NO_ASISTIO':
                return '<span class="label label-danger" style="font-size: 12px; padding: 5px 10px; border-radius: 4px; background-color: #dc2626;"><i class="fa fa-times-circle"></i> NO ASISTIÓ / NO INGRESÓ</span>';
            default:
                return '<span class="label label-default">' . e($this->estado) . '</span>';
        }
    }
}

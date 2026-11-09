<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class AsistenciaIpAutorizada extends Model
{
    protected $table = 'asistencia_ips_autorizadas';

    protected $fillable = [
        'ip_prefijo',
        'descripcion',
        'activo',
        'creado_por',
    ];

    /**
     * Asegura de manera resiliente que la tabla exista en base de datos.
     * Si no existe, la crea y siembra los prefijos por defecto solicitados.
     */
    public static function checkTable()
    {
        try {
            if (!Schema::hasTable('asistencia_ips_autorizadas')) {
                Schema::create('asistencia_ips_autorizadas', function (Blueprint $table) {
                    $table->id();
                    $table->string('ip_prefijo', 50)->unique();
                    $table->string('descripcion', 255)->nullable();
                    $table->boolean('activo')->default(true);
                    $table->string('creado_por', 100)->nullable();
                    $table->timestamps();
                });

                // Prefijos base solicitados por el usuario
                self::insert([
                    [
                        'ip_prefijo' => '190.217.19.',
                        'descripcion' => 'Palacio de Justicia de Cali (Sede Principal)',
                        'activo' => 1,
                        'creado_por' => 'sistema',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                    [
                        'ip_prefijo' => '190.217.24.',
                        'descripcion' => 'Edificio Goya / Sedes Administrativas Cali',
                        'activo' => 1,
                        'creado_por' => 'sistema',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                    [
                        'ip_prefijo' => '190.217.80.',
                        'descripcion' => 'Palacio Nacional / Sedes Circuito Valle',
                        'activo' => 1,
                        'creado_por' => 'sistema',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                ]);
            }
        } catch (\Throwable $e) {
            // Silencioso si no se tienen permisos DDL o si ya existe
        }
    }

    /**
     * Retorna el listado de prefijos IP activos en el sistema.
     *
     * @return array
     */
    public static function getIpsActivas()
    {
        self::checkTable();

        try {
            $ips = self::where('activo', 1)->pluck('ip_prefijo')->toArray();
            if (empty($ips)) {
                return ['190.217.19.', '190.217.24.', '190.217.80.'];
            }
            return $ips;
        } catch (\Throwable $e) {
            return ['190.217.19.', '190.217.24.', '190.217.80.'];
        }
    }

    /**
     * Valida si una dirección IP dada inicia con alguno de los prefijos autorizados activos.
     *
     * @param string|null $ip
     * @return bool
     */
    public static function esIpValida($ip)
    {
        if (empty($ip)) {
            return false;
        }

        $validIps = self::getIpsActivas();
        foreach ($validIps as $validIp) {
            $prefijo = trim($validIp);
            if ($prefijo !== '' && strpos($ip, $prefijo) === 0) {
                return true;
            }
        }

        return false;
    }
}

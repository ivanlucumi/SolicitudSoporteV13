<?php

namespace App\Exports;

use App\Models\SolicitudAlmacen;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AlmacenExport implements FromQuery, WithHeadings, WithMapping, WithChunkReading, ShouldAutoSize
{
    use Exportable;

    protected $query;

    public function __construct($requerimientos = null)
    {
        if ($requerimientos instanceof EloquentBuilder || $requerimientos instanceof QueryBuilder) {
            $this->query = $requerimientos;
        } elseif ($requerimientos instanceof Collection) {
            $ids = $requerimientos->pluck('id')->filter()->toArray();
            if (!empty($ids)) {
                $this->query = SolicitudAlmacen::whereIn('id', $ids);
            } else {
                $this->query = SolicitudAlmacen::query()->whereRaw('1 = 0');
            }
        } elseif (is_array($requerimientos) && !empty($requerimientos)) {
            $this->query = SolicitudAlmacen::whereIn('id', $requerimientos);
        } else {
            $this->query = SolicitudAlmacen::query();
        }
    }

    public function query()
    {
        return $this->query;
    }

    public function chunkSize(): int
    {
        return 500;
    }

    public function headings(): array
    {
        return [
            "NUMERO SEGUIMIENTO",
            "DESPACHO ID",
            "DESPACHO",
            "CIRCUITO",
            "ID ELEMENTO",
            "ELEMENTO",
            "CANTIDAD SOLICITADA",
            "CANTIDAD ENTREGADA",
            "FECHA SOLICITUD",
            "FECHA RESPUESTA",
            "OBSERVACIONES",
            "OBSERVACION CIERRE",
            "TITULAR DESPACHO CEDULA",
            "TITULAR DESPACHO NOMBRE",
            "TITULAR DESPACHO APELLIDO",
            "QUIEN ATENDIÓ"
        ];
    }

    public function map($row): array
    {
        return [
            $row->num_seguimiento ?? 'S/N',
            $row->id_despacho ?? '',
            $row->despacho ?? '',
            $row->circuito ?? '',
            $row->id_elemento ?? '',
            $row->elemento ?? '',
            $row->cantidad ?? 0,
            $row->cantidad_entregada ?? 0,
            $row->fecha_solicitud ?? '',
            $row->fecha_respuesta ?? '',
            $row->observaciones ?? '',
            $row->observacion_cierre ?? '',
            $row->cedula ?? '',
            $row->nombre ?? '',
            $row->apellido ?? '',
            $row->quien_atendio ?? '',
        ];
    }
}

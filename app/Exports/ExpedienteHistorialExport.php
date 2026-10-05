<?php

namespace App\Exports;

use App\Models\EstadoExpedientePrestamo;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ExpedienteHistorialExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles
{
    protected $radicado;
    protected $nombre;
    protected $fecha_inicio;
    protected $fecha_fin;

    public function __construct($radicado, $nombre, $fecha_inicio, $fecha_fin)
    {
        $this->radicado = $radicado;
        $this->nombre = $nombre;
        $this->fecha_inicio = $fecha_inicio;
        $this->fecha_fin = $fecha_fin;
    }

    public function collection()
    {
        $query = EstadoExpedientePrestamo::with('Expediente');

        if(!empty($this->radicado) || !empty($this->nombre)){
            $query->whereHas('Expediente', function($q) {
                $q->where(function($subq) {
                    if(!empty($this->radicado)){
                        $subq->where('radicado', 'like', '%'.$this->radicado.'%')
                             ->orWhere('ni', 'like', '%'.$this->radicado.'%');
                    }
                    if(!empty($this->nombre)){
                        $subq->orWhere('nombre_procesado', 'like', '%'.$this->nombre.'%');
                    }
                });
            });
        }

        if (!empty($this->fecha_inicio)) {
            $query->whereDate('fecha_devolucion', '>=', $this->fecha_inicio);
        }
        if (!empty($this->fecha_fin)) {
            $query->whereDate('fecha_devolucion', '<=', $this->fecha_fin);
        }

        $prestamos = $query->orderBy('id', 'DESC')->get();

        return $prestamos->map(function ($prestamo) {
            return [
                'radicado' => $prestamo->Expediente->radicado ?? '',
                'ni' => $prestamo->Expediente->ni ?? '',
                'procesado' => ($prestamo->Expediente->cedula_procesado ?? '') . ' - ' . ($prestamo->Expediente->nombre_procesado ?? ''),
                'delito' => $prestamo->Expediente->delito ?? '',
                'sede' => $prestamo->Expediente->sede ?? '',
                'quien_presto' => $prestamo->prestado_a_nombre ?? '',
                'fecha_prestamo' => $prestamo->prestado_a_fecha ?? '',
                'despacho' => $prestamo->prestado_a_despacho ?? '',
                'observaciones' => $prestamo->observaciones ?? '',
                'quien_entrega' => $prestamo->quien_presta ?? '',
                'fecha_devolucion' => $prestamo->fecha_devolucion ?? '',
                'quien_recibe' => $prestamo->quien_devuelve ?? '',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'RADICACIÓN',
            'NI',
            'PROCESADO',
            'DELITO',
            'SEDE',
            'QUIÉN PRESTÓ',
            'FECHA DE PRÉSTAMO',
            'DESPACHO',
            'OBSERVACIONES',
            'QUIÉN ENTREGA',
            'FECHA DEVOLUCIÓN',
            'QUIÉN RECIBE (DEVOLUCIÓN)',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => [
                    'bold'  => true,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType'   => 'solid',
                    'startColor' => ['rgb' => '004182'],
                ],
            ],
        ];
    }
}

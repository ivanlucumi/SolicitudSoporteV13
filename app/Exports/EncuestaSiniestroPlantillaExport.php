<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class EncuestaSiniestroPlantillaExport implements FromArray, WithHeadings, WithStyles, WithColumnWidths, WithTitle
{
    public function title(): string
    {
        return 'Plantilla Siniestros';
    }

    public function headings(): array
    {
        return [
            'GRUPO_SINIESTRO',
            'CODIGO_DESPACHO',
            'NOMBRE_DESPACHO',
            'CIUDAD',
            'DIRECCION',
            'CORREO_DESPACHO',
            'TITULAR_NOMBRE',
            'TITULAR_CEDULA',
            'TITULAR_CARGO',
            'TITULAR_CORREO',
            'TITULAR_TELEFONO',
            'FECHA_SINIESTRO',
            'ESTADO',
            'OBSERVACIONES_GENERALES',
            'TIPO_ELEMENTO',
            'NOMBRE_ELEMENTO',
            'PLACA',
            'SERIAL',
            'MARCA',
            'MODELO',
            'ESTADO_ANTERIOR',
            'ESTADO_POSTERIOR',
            'DESCRIPCION_DANO',
            'OBSERVACIONES_ELEMENTO',
        ];
    }

    public function array(): array
    {
        return [
            [
                '1',                                        // GRUPO_SINIESTRO (Mismo caso: 2 elementos)
                '760013105001',                             // CODIGO_DESPACHO
                'JUZGADO 01 CIVIL MUNICIPAL DE CALI',       // NOMBRE_DESPACHO (Opcional si tiene código)
                'CALI',                                     // CIUDAD (Opcional)
                'CALLE 12 # 4-20 PISO 3',                   // DIRECCION (Opcional)
                'j01cmpalcali@cendoj.ramajudicial.gov.co',   // CORREO_DESPACHO (Opcional)
                'CARLOS ANDRÉS PÉREZ GÓMEZ',                // TITULAR_NOMBRE
                '16789456',                                 // TITULAR_CEDULA
                'JUEZ MUNICIPAL',                           // TITULAR_CARGO
                'cperezg@cendoj.ramajudicial.gov.co',       // TITULAR_CORREO
                '3101234567',                               // TITULAR_TELEFONO
                date('Y-m-d'),                              // FECHA_SINIESTRO (YYYY-MM-DD)
                'registrado',                               // ESTADO (registrado, borrador, etc.)
                'DAÑOS CAUSADOS POR FUERTE DESCARGA ELÉCTRICA TRAS TORMENTA', // OBSERVACIONES_GENERALES
                'COMPUTADOR DE ESCRITORIO',                 // TIPO_ELEMENTO
                'COMPUTADOR TODO EN UNO HP',                // NOMBRE_ELEMENTO
                'PLA-102938',                               // PLACA (Si coincide con inventario se enlaza)
                'MXL82910AA',                               // SERIAL
                'HP',                                       // MARCA
                'PRODESK 400 G6',                           // MODELO
                'BUENO',                                    // ESTADO_ANTERIOR
                'DAÑADO',                                   // ESTADO_POSTERIOR
                'FUENTE DE PODER Y TARJETA MADRE QUEMADAS POR SOBREVOLTAJE', // DESCRIPCION_DANO
                'UBICADO EN EL PUESTO DE LA SECRETARÍA',    // OBSERVACIONES_ELEMENTO
            ],
            [
                '1',                                        // GRUPO_SINIESTRO (Mismo caso 1: segundo elemento)
                '760013105001',                             // CODIGO_DESPACHO
                'JUZGADO 01 CIVIL MUNICIPAL DE CALI',       // NOMBRE_DESPACHO
                'CALI',                                     // CIUDAD
                'CALLE 12 # 4-20 PISO 3',                   // DIRECCION
                'j01cmpalcali@cendoj.ramajudicial.gov.co',   // CORREO_DESPACHO
                'CARLOS ANDRÉS PÉREZ GÓMEZ',                // TITULAR_NOMBRE
                '16789456',                                 // TITULAR_CEDULA
                'JUEZ MUNICIPAL',                           // TITULAR_CARGO
                'cperezg@cendoj.ramajudicial.gov.co',       // TITULAR_CORREO
                '3101234567',                               // TITULAR_TELEFONO
                date('Y-m-d'),                              // FECHA_SINIESTRO
                'registrado',                               // ESTADO
                'DAÑOS CAUSADOS POR FUERTE DESCARGA ELÉCTRICA TRAS TORMENTA', // OBSERVACIONES_GENERALES
                'IMPRESORA',                                // TIPO_ELEMENTO
                'IMPRESORA MULTIFUNCIONAL LASERJET',        // NOMBRE_ELEMENTO
                'PLA-102939',                               // PLACA
                'VNB3K82910',                               // SERIAL
                'HP',                                       // MARCA
                'LASERJET ENTERPRISE M406',                 // MODELO
                'BUENO',                                    // ESTADO_ANTERIOR
                'INOPERATIVO',                              // ESTADO_POSTERIOR
                'NO ENCIENDE, HUELE A QUEMADO TRAS DESCARGA', // DESCRIPCION_DANO
                'EQUIPO DE IMPRESIÓN COMPARTIDO DEL DESPACHO', // OBSERVACIONES_ELEMENTO
            ],
            [
                '2',                                        // GRUPO_SINIESTRO (Caso 2: otro siniestro)
                '760013104002',                             // CODIGO_DESPACHO
                'JUZGADO 02 LABORAL DEL CIRCUITO DE CALI',  // NOMBRE_DESPACHO
                'CALI',                                     // CIUDAD
                'CRA 10 # 12-15 PISO 5',                    // DIRECCION
                'j02lctocali@cendoj.ramajudicial.gov.co',   // CORREO_DESPACHO
                'MARÍA FERNANDA LÓPEZ RESTREPO',            // TITULAR_NOMBRE
                '31456789',                                 // TITULAR_CEDULA
                'JUEZ DE CIRCUITO',                         // TITULAR_CARGO
                'mlopezr@cendoj.ramajudicial.gov.co',       // TITULAR_CORREO
                '3157654321',                               // TITULAR_TELEFONO
                date('Y-m-d', strtotime('-1 day')),         // FECHA_SINIESTRO
                'registrado',                               // ESTADO
                'HURTO DE EQUIPO PORTÁTIL EN SEDE JUDICIAL', // OBSERVACIONES_GENERALES
                'PORTATIL',                                 // TIPO_ELEMENTO
                'PORTATIL LENOVO THINKPAD',                 // NOMBRE_ELEMENTO
                'PLA-504938',                               // PLACA
                'PF1A99201',                                // SERIAL
                'LENOVO',                                   // MARCA
                'THINKPAD L14 GEN 2',                       // MODELO
                'BUENO',                                    // ESTADO_ANTERIOR
                'HURTADO',                                  // ESTADO_POSTERIOR
                'FORZARON CERRADURA DE OFICINA Y SUSTRAJERON EL EQUIPO', // DESCRIPCION_DANO
                'SE REALIZÓ DENUNCIA ANTE POLICÍA NACIONAL', // OBSERVACIONES_ELEMENTO
            ],
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        // Estilo de la cabecera
        $sheet->getStyle('A1:X1')->applyFromArray([
            'font' => [
                'bold'  => true,
                'color' => ['argb' => 'FFFFFFFF'],
                'size'  => 11,
            ],
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FF0A2A4A'], // Navy Blue
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
                'wrapText'   => true,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color'       => ['argb' => 'FFCCCCCC'],
                ],
            ],
        ]);

        $sheet->getRowDimension(1)->setRowHeight(32);

        // Estilo de las filas de ejemplo
        $sheet->getStyle('A2:X4')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_HAIR,
                    'color'       => ['argb' => 'FFE0E0E0'],
                ],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Centrar columnas específicas
        $sheet->getStyle('A2:B4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('H2:H4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('L2:M4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('Q2:R4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('U2:V4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        return [];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 18, // GRUPO_SINIESTRO
            'B' => 20, // CODIGO_DESPACHO
            'C' => 38, // NOMBRE_DESPACHO
            'D' => 16, // CIUDAD
            'E' => 28, // DIRECCION
            'F' => 35, // CORREO_DESPACHO
            'G' => 30, // TITULAR_NOMBRE
            'H' => 18, // TITULAR_CEDULA
            'I' => 22, // TITULAR_CARGO
            'J' => 32, // TITULAR_CORREO
            'K' => 18, // TITULAR_TELEFONO
            'L' => 18, // FECHA_SINIESTRO
            'M' => 16, // ESTADO
            'N' => 45, // OBSERVACIONES_GENERALES
            'O' => 25, // TIPO_ELEMENTO
            'P' => 32, // NOMBRE_ELEMENTO
            'Q' => 18, // PLACA
            'R' => 22, // SERIAL
            'S' => 16, // MARCA
            'T' => 22, // MODELO
            'U' => 18, // ESTADO_ANTERIOR
            'V' => 18, // ESTADO_POSTERIOR
            'W' => 45, // DESCRIPCION_DANO
            'X' => 40, // OBSERVACIONES_ELEMENTO
        ];
    }
}

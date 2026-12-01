<?php

namespace App\Imports\Concerns;

use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

trait ParsesExcelDates
{
    /**
     * Convierte fechas de Excel (serial numérico, d/m/Y, d-m-Y, Y-m-d, etc.)
     * al formato estándar de base de datos Y-m-d (AÑO-MES-DIA).
     */
    protected function parseExcelDate($value): ?string
    {
        if ($value === null) {
            return null;
        }

        if ($value instanceof \DateTimeInterface) {
            $year = (int) $value->format('Y');
            return ($year > 1900 && $year <= 2100) ? $value->format('Y-m-d') : null;
        }

        $trimmed = trim((string) $value);
        if ($trimmed === '' || in_array(strtolower($trimmed), ['0', '0000-00-00', 'null', 'n/a', '-'], true)) {
            return null;
        }

        try {
            if (is_numeric($trimmed)) {
                $dt = ExcelDate::excelToDateTimeObject((float) $trimmed);
                $year = (int) $dt->format('Y');
                return ($year > 1900 && $year <= 2100) ? $dt->format('Y-m-d') : null;
            }

            $formats = [
                '!d/m/Y',
                '!d-m-Y',
                '!Y-m-d',
                '!Y/m/d',
                '!d/m/Y H:i:s',
                '!d/m/Y H:i',
                '!d-m-Y H:i:s',
                '!d-m-Y H:i',
                '!Y-m-d H:i:s',
                '!d/m/y',
                '!d-m-y',
            ];

            foreach ($formats as $format) {
                try {
                    $date = Carbon::createFromFormat($format, $trimmed);
                    $errors = Carbon::getLastErrors();
                    $hasErrors = is_array($errors) && (($errors['warning_count'] ?? 0) > 0 || ($errors['error_count'] ?? 0) > 0);
                    if ($date !== false && !$hasErrors && $date->year > 1900 && $date->year <= 2100) {
                        return $date->format('Y-m-d');
                    }
                } catch (\Throwable $e) {
                    continue;
                }
            }

            // Reemplazar '/' por '-' si aún queda una cadena tipo d/m/Y para evitar ambigüedad m/d/Y de strtotime
            $normalized = str_contains($trimmed, '/') ? str_replace('/', '-', $trimmed) : $trimmed;
            $parsed = Carbon::parse($normalized);
            return ($parsed->year > 1900 && $parsed->year <= 2100) ? $parsed->format('Y-m-d') : null;
        } catch (\Throwable $e) {
            return null;
        }
    }
}

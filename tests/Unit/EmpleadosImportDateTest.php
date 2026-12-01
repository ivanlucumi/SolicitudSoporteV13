<?php

namespace Tests\Unit;

use App\Imports\Concerns\ParsesExcelDates;
use App\Imports\EmpleadosImports;
use App\Models\Empleado;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class EmpleadosImportDateTest extends TestCase
{
    use ParsesExcelDates;

    protected function setUp(): void
    {
        parent::setUp();

        if (! Schema::hasTable('empleados')) {
            Schema::create('empleados', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('cedulaE')->unique();
                $table->string('nameE', 255)->nullable();
                $table->string('lastnameE', 255)->nullable();
                $table->string('genero', 20)->nullable();
                $table->string('clase_nombramiento', 100)->nullable();
                $table->string('cod_cargo', 50)->nullable();
                $table->string('cargo_titular', 255)->nullable();
                $table->string('cod_dependencia', 50)->nullable();
                $table->string('dependencia_titular', 255)->nullable();
                $table->string('dependencia_provisional', 255)->nullable();
                $table->string('ciudad_ubicacion_laboral', 150)->nullable();
                $table->string('cod_despacho', 50)->nullable();
                $table->date('fecha_expedicion')->nullable();
                $table->date('fecha_retiro')->nullable();
                $table->string('estado', 20)->default('A');
                $table->timestamps();
            });
        }
    }

    public function test_parses_day_month_year_slash_dates_to_iso_format(): void
    {
        $this->assertSame('2022-11-25', $this->parseExcelDate('25/11/2022'));
        $this->assertSame('2022-11-05', $this->parseExcelDate('05/11/2022'));
        $this->assertSame('2023-01-05', $this->parseExcelDate('5/1/2023'));
        $this->assertSame('2022-11-25', $this->parseExcelDate('25-11-2022'));
        $this->assertSame('2022-11-25', $this->parseExcelDate('2022-11-25'));
        $this->assertSame('2022-11-25', $this->parseExcelDate('25/11/2022 14:30:00'));
        $this->assertSame('2022-11-25', $this->parseExcelDate(44890));
        $this->assertNull($this->parseExcelDate('0'));
        $this->assertNull($this->parseExcelDate('32/13/2022'));
    }

    public function test_empleados_imports_converts_25_11_2022_to_year_month_day(): void
    {
        $row = array_fill(0, 48, null);
        $row[0] = '760013105001';
        $row[5] = '25/11/2022';
        $row[6] = '1144001122';
        $row[12] = 'PEREZ';
        $row[13] = 'GOMEZ';
        $row[14] = 'JUAN';
        $row[15] = 'CARLOS';
        $row[19] = '05/03/2024';
        $row[25] = 'PROPIEDAD';
        $row[28] = '31/12/2025';
        $row[39] = 'CALI';

        $importer = new EmpleadosImports();
        $importer->collection(new Collection([$row]));

        $empleado = Empleado::where('cedulaE', '1144001122')->first();

        $this->assertNotNull($empleado);
        $this->assertSame('2022-11-25', $empleado->fecha_expedicion);
        $this->assertSame('2025-12-31', $empleado->fecha_retiro->format('Y-m-d'));
        $this->assertSame(1, $importer->rowsImported);
        $this->assertSame(0, $importer->rowsError);
    }
}

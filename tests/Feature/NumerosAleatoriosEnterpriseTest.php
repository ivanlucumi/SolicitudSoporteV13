<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class NumerosAleatoriosEnterpriseTest extends TestCase
{
    /**
     * 1. La vista /numeros-aleatorios carga correctamente y cumple con los estándares
     * de diseño institucional sin degradados.
     */
    public function test_numeros_aleatorios_page_loads_and_has_no_custom_gradients(): void
    {
        $response = $this->get('/numeros-aleatorios');

        $response->assertStatus(200);
        $content = $response->getContent();

        // Elementos visuales clave
        $this->assertStringContainsString('Generador y Sorteador Criptográfico', $content);
        $this->assertStringContainsString('id="btnExecuteDraw"', $content);
        $this->assertStringContainsString('id="drumStage"', $content);
        $this->assertStringContainsString('id="ballGrid"', $content);
        $this->assertStringContainsString('id="btnOpenVerifierModal"', $content);

        // Sin degradados en el código de la vista personalizada
        $viewSource = file_get_contents(resource_path('views/NumerosAleatorios.blade.php'));
        $this->assertStringNotContainsString('linear-gradient', $viewSource);
        $this->assertStringNotContainsString('radial-gradient', $viewSource);
    }

    /**
     * 2. Generación básica criptográfica con garantía de unicidad y firma digital.
     */
    public function test_generate_unique_numbers_with_signature(): void
    {
        $response = $this->postJson('/generar-numeros', [
            'min' => 1,
            'max' => 20,
            'count' => 10,
            'unique' => true,
            'sort' => 'asc',
            'draw_title' => 'Sorteo de Prueba Unicidad'
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'numbers',
            'draw_order',
            'timestamp',
            'draw_id',
            'verification_code',
            'signature',
            'min',
            'max',
            'count',
            'unique',
            'security' => ['engine', 'standard', 'signature_algo']
        ]);

        $data = $response->json();
        $this->assertCount(10, $data['numbers']);
        // Cero duplicados en el resultado
        $this->assertCount(10, array_unique($data['numbers']));
        // Orden ascendente solicitado
        $sorted = $data['numbers'];
        sort($sorted);
        $this->assertEquals($sorted, $data['numbers']);
        // Código de verificación institucional con prefijo SIRIS
        $this->assertStringStartsWith('SIRIS-', $data['verification_code']);
    }

    /**
     * 3. Prevención de repetición y respeto estricto de exclusiones (Anti-Fraude).
     */
    public function test_respects_exclusions_and_prevents_repeated_numbers(): void
    {
        // En el rango 1 a 5, excluimos 2, 3 y 4. Solo pueden salir 1 y 5.
        $response = $this->postJson('/generar-numeros', [
            'min' => 1,
            'max' => 5,
            'count' => 2,
            'unique' => true,
            'exclude' => [2, 3, 4]
        ]);

        $response->assertStatus(200);
        $numbers = $response->json('numbers');
        $this->assertCount(2, $numbers);
        $this->assertContains(1, $numbers);
        $this->assertContains(5, $numbers);
        $this->assertNotContains(2, $numbers);
        $this->assertNotContains(3, $numbers);
        $this->assertNotContains(4, $numbers);
    }

    /**
     * 4. Validación matemática: Falla si se piden más números únicos de los disponibles.
     */
    public function test_fails_when_unique_numbers_exceed_available_pool(): void
    {
        // Rango de 1 a 5 = 5 números. Excluimos 3. Quedan 2. Pedimos 3 únicos.
        $response = $this->postJson('/generar-numeros', [
            'min' => 1,
            'max' => 5,
            'count' => 3,
            'unique' => true,
            'exclude' => [1, 2, 3]
        ]);

        $response->assertStatus(422);
        $response->assertJsonStructure(['error']);
    }

    /**
     * 5. Protección contra desbordamiento de memoria (DoS / Anti-Agotamiento).
     * Rangos gigantescos no deben colapsar la memoria de PHP.
     */
    public function test_large_range_does_not_exhaust_memory(): void
    {
        $response = $this->postJson('/generar-numeros', [
            'min' => 1,
            'max' => 500000000,
            'count' => 10,
            'unique' => true
        ]);

        $response->assertStatus(200);
        $numbers = $response->json('numbers');
        $this->assertCount(10, $numbers);
        $this->assertCount(10, array_unique($numbers));
    }

    /**
     * 6. Verificación de autenticidad en tiempo real mediante el endpoint público.
     */
    public function test_verify_draw_authenticity(): void
    {
        // Generar un sorteo
        $genResponse = $this->postJson('/generar-numeros', [
            'min' => 10,
            'max' => 50,
            'count' => 3,
            'unique' => true,
            'draw_title' => 'Sorteo para Auditoría'
        ]);

        $genData = $genResponse->json();
        $code = $genData['verification_code'];
        $drawId = $genData['draw_id'];

        // 1. Validar por código corto
        $verifyRes1 = $this->postJson('/verificar-sorteo', ['code' => $code]);
        $verifyRes1->assertStatus(200);
        $this->assertTrue($verifyRes1->json('valid'));
        $this->assertEquals($genData['numbers'], $verifyRes1->json('certificate.numbers'));

        // 2. Validar por UUID
        $verifyRes2 = $this->postJson('/verificar-sorteo', ['code' => $drawId]);
        $verifyRes2->assertStatus(200);
        $this->assertTrue($verifyRes2->json('valid'));

        // 3. Código inexistente
        $invalidRes = $this->postJson('/verificar-sorteo', ['code' => 'SIRIS-FAKE-0000-0000']);
        $invalidRes->assertStatus(404);
        $this->assertFalse($invalidRes->json('valid'));
    }
}

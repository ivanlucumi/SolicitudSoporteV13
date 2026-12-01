<?php

namespace Tests\Unit;

use App\Services\PublicHtmlStorageService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use Tests\TestCase;

class PublicHtmlStorageTest extends TestCase
{
    public function test_default_disk_and_module_disks_point_outside_project_to_public_html(): void
    {
        $expectedRoot = realpath(base_path('../public_html')) ?: str_replace(['/', '\\'], DIRECTORY_SEPARATOR, base_path('../public_html'));

        $this->assertSame('public_html', config('filesystems.default'));

        $defaultRoot = rtrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, Storage::path('')), DIRECTORY_SEPARATOR);
        $publicHtmlRoot = rtrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, Storage::disk('public_html')->path('')), DIRECTORY_SEPARATOR);
        $videosRoot = rtrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, Storage::disk('videos')->path('')), DIRECTORY_SEPARATOR);
        $escalafonRoot = rtrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, Storage::disk('Escalafon')->path('')), DIRECTORY_SEPARATOR);
        $localRoot = rtrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, Storage::disk('local')->path('')), DIRECTORY_SEPARATOR);

        $this->assertSame($expectedRoot, $publicHtmlRoot);
        $this->assertSame($expectedRoot, $defaultRoot);
        $this->assertSame($expectedRoot . DIRECTORY_SEPARATOR . 'video', $videosRoot);
        $this->assertSame($expectedRoot . DIRECTORY_SEPARATOR . 'Escalafon', $escalafonRoot);
        $this->assertSame($expectedRoot . DIRECTORY_SEPARATOR . 'img', $localRoot);
    }

    public function test_public_html_storage_service_creates_folders_stores_consults_and_blocks_traversal(): void
    {
        Storage::fake('public_html');

        $service = app(PublicHtmlStorageService::class);
        $file = UploadedFile::fake()->create('video_prueba.mp4', 100, 'video/mp4');

        $savedName = $service->storeUploadedFile($file, 'video/institucional', 'vid');

        $this->assertTrue($service->exists('video/institucional/' . $savedName));
        $this->assertTrue($service->delete('video/institucional/' . $savedName));
        $this->assertFalse($service->exists('video/institucional/' . $savedName));

        $this->expectException(InvalidArgumentException::class);
        $service->sanitizePath('../../.env');
    }
}

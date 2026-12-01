<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

class PublicHtmlStorageService
{
    public const DISK = 'public_html';

    /**
     * Normaliza rutas relativas dentro de public_html evitando directory traversal (../).
     */
    public function sanitizePath(string $relativePath): string
    {
        $normalized = str_replace('\\', '/', trim($relativePath));
        $normalized = ltrim($normalized, '/');

        if ($normalized === '' || str_contains($normalized, '..') || str_contains($normalized, "\0")) {
            throw new InvalidArgumentException('Ruta de almacenamiento inválida.');
        }

        return $normalized;
    }

    /**
     * Asegura que una subcarpeta exista dentro de public_html.
     */
    public function ensureDirectory(string $folder): string
    {
        $cleanFolder = $this->sanitizePath($folder);
        $disk = Storage::disk(self::DISK);

        if (!$disk->exists($cleanFolder)) {
            $disk->makeDirectory($cleanFolder);
        }

        return $cleanFolder;
    }

    /**
     * Guarda un archivo subido en public_html/<carpeta> con nombre seguro y retorna el nombre de archivo.
     */
    public function storeUploadedFile(UploadedFile $file, string $folder, ?string $prefix = null, ?string $customFileName = null): string
    {
        $cleanFolder = $this->ensureDirectory($folder);

        if ($customFileName !== null && $customFileName !== '') {
            $fileName = basename(str_replace('\\', '/', $customFileName));
        } else {
            $extension = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'bin');
            $safePrefix = $prefix ? preg_replace('/[^A-Za-z0-9_-]/', '', $prefix) . '_' : '';
            $fileName = $safePrefix . date('Ymd_His') . '_' . Str::random(8) . '.' . $extension;
        }

        Storage::disk(self::DISK)->putFileAs($cleanFolder, $file, $fileName);

        return $fileName;
    }

    /**
     * Verifica si existe un archivo en public_html.
     */
    public function exists(string $relativePath): bool
    {
        $cleanPath = $this->sanitizePath($relativePath);
        return Storage::disk(self::DISK)->exists($cleanPath);
    }

    /**
     * Obtiene la ruta absoluta en disco dentro de public_html.
     */
    public function path(string $relativePath): string
    {
        $cleanPath = $this->sanitizePath($relativePath);
        return Storage::disk(self::DISK)->path($cleanPath);
    }

    /**
     * Elimina un archivo dentro de public_html si existe.
     */
    public function delete(string $relativePath): bool
    {
        $cleanPath = $this->sanitizePath($relativePath);
        $disk = Storage::disk(self::DISK);

        return $disk->exists($cleanPath) ? $disk->delete($cleanPath) : false;
    }
}

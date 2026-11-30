<?php

namespace App\Support\Documents;

use Illuminate\Support\Facades\Storage;
use RuntimeException;

final class DocumentAssets
{
    public static function dataUri(?string $path, string $defaultPath): string
    {
        $path = $path ?: $defaultPath;
        $absolutePath = str_starts_with($path, 'images/')
            ? public_path($path)
            : Storage::disk('public')->path($path);

        if (!is_file($absolutePath) || !is_readable($absolutePath)) {
            throw new RuntimeException("Fichier de document introuvable ou illisible : {$path}");
        }

        $mimeType = mime_content_type($absolutePath);
        if (!in_array($mimeType, ['image/png', 'image/jpeg'], true)) {
            throw new RuntimeException("Format d’image non pris en charge : {$path}");
        }

        $contents = file_get_contents($absolutePath);
        if ($contents === false) {
            throw new RuntimeException("Impossible de lire le fichier de document : {$path}");
        }

        return 'data:' . $mimeType . ';base64,' . base64_encode($contents);
    }

    public static function screenUrl(?string $path, string $defaultPath): string
    {
        $path = $path ?: $defaultPath;

        return str_starts_with($path, 'images/')
            ? asset($path)
            : Storage::disk('public')->url($path);
    }

    public static function stylesheet(): string
    {
        $path = resource_path('css/documents.css');
        if (!is_file($path) || !is_readable($path)) {
            throw new RuntimeException('Feuille de style des documents introuvable ou illisible.');
        }

        $contents = file_get_contents($path);
        if ($contents === false) {
            throw new RuntimeException('Impossible de lire la feuille de style des documents.');
        }

        return $contents;
    }
}

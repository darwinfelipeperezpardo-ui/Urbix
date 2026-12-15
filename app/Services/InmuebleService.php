<?php

namespace App\Services;

use App\Models\Fotografia;
use App\Models\Inmueble;
use App\Models\Usuario;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class InmuebleService
{
    /**
     * Create a property, sync its gallery photos, and optionally attach an owner.
     *
     * @param  array<string, mixed>  $data
     */
    public function createProperty(array $data, ?Usuario $owner = null): Inmueble
    {
        return DB::transaction(function () use ($data, $owner): Inmueble {
            $inmueble = Inmueble::create($this->extractAttributes($data));

            $this->syncGallery(
                $inmueble,
                $data['foto'] ?? null,
                $data['galeria_urls'] ?? null,
                $data['foto_archivo'] ?? null,
                $data['galeria_archivos'] ?? []
            );

            if ($owner) {
                $inmueble->propietarios()->sync([
                    $owner->id_usuario => ['fecha_registro' => now()->toDateTimeString()],
                ]);
            }

            return $inmueble;
        });
    }

    /**
     * Update a property, sync its gallery photos, and optionally update its owner.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateProperty(Inmueble $inmueble, array $data, ?Usuario $owner = null, bool $syncOwner = false): Inmueble
    {
        return DB::transaction(function () use ($inmueble, $data, $owner, $syncOwner): Inmueble {
            $inmueble->update($this->extractAttributes($data));

            $hasNewFiles = ($data['foto_archivo'] ?? null) instanceof UploadedFile
                || ! empty($data['galeria_archivos']);
            $hasNewUrls = ! empty($data['foto']) || ! empty($data['galeria_urls']);

            if ($hasNewFiles || $hasNewUrls) {
                $this->syncGallery(
                    $inmueble,
                    $data['foto'] ?? null,
                    $data['galeria_urls'] ?? null,
                    $data['foto_archivo'] ?? null,
                    $data['galeria_archivos'] ?? []
                );
            }

            if ($syncOwner) {
                $inmueble->propietarios()->sync(
                    $owner ? [$owner->id_usuario => ['fecha_registro' => now()->toDateTimeString()]] : []
                );
            }

            return $inmueble;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function extractAttributes(array $data): array
    {
        return [
            'titulo' => trim((string) $data['titulo']),
            'descripcion' => trim((string) $data['descripcion']),
            'tipo_inmueble' => (string) $data['tipo'],
            'precio' => $data['precio'],
            'direccion' => trim((string) $data['direccion']),
            'ciudad' => trim((string) $data['ciudad']),
            'area_m2' => $data['area_m2'] ?? null,
            'habitaciones' => $data['habitaciones'] ?? null,
            'banos' => $data['banos'] ?? null,
            'garajes' => $data['garajes'] ?? null,
            'estado' => (string) $data['estado'],
            'destacado' => (bool) ($data['destacado'] ?? false),
        ];
    }

    /**
     * @param  array<int, UploadedFile>  $galleryFiles
     */
    private function syncGallery(
        Inmueble $inmueble,
        ?string $coverUrl,
        ?string $extraUrlsRaw,
        ?UploadedFile $coverFile = null,
        array $galleryFiles = []
    ): void {
        $urls = [];

        if ($coverFile instanceof UploadedFile) {
            $storedPath = $coverFile->store('inmuebles', 'public');
            $urls[] = 'storage/'.$storedPath;
        } else {
            $resolvedCover = trim((string) $coverUrl);
            if ($resolvedCover !== '') {
                $urls[] = $resolvedCover;
            } elseif ($inmueble->fotografias()->exists()) {
                $existingCover = $inmueble->fotografias()->orderBy('orden')->value('url');
                if ($existingCover) {
                    $urls[] = $existingCover;
                }
            }
        }

        if ($urls === []) {
            $urls[] = (string) config('urbix.default_property_photo');
        }

        foreach ($galleryFiles as $file) {
            if ($file instanceof UploadedFile) {
                $storedGalleryPath = $file->store('inmuebles', 'public');
                $galleryUrl = 'storage/'.$storedGalleryPath;
                if (! in_array($galleryUrl, $urls, true)) {
                    $urls[] = $galleryUrl;
                }
            }
        }

        if ($extraUrlsRaw !== null && trim($extraUrlsRaw) !== '') {
            $lines = preg_split('/\r\n|\r|\n/', $extraUrlsRaw) ?: [];
            foreach ($lines as $line) {
                $trimmed = trim($line);
                if ($trimmed !== '' && filter_var($trimmed, FILTER_VALIDATE_URL) && ! in_array($trimmed, $urls, true)) {
                    $urls[] = $trimmed;
                }
            }
        }

        $inmueble->fotografias()->delete();

        foreach ($urls as $index => $url) {
            Fotografia::create([
                'id_inmueble' => $inmueble->id_inmueble,
                'url' => $url,
                'descripcion' => $index === 0 ? 'Portada' : 'Galería '.($index + 1),
                'orden' => $index + 1,
                'fecha_publicacion' => now(),
            ]);
        }
    }
}

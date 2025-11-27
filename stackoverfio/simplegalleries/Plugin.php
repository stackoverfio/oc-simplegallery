<?php

namespace stackoverfio\Simplegalleries;

use System\Classes\PluginBase;
use System\Models\File;

class Plugin extends PluginBase
{
    public function register()
    {
        $this->registerConsoleCommand('simplegalleries.refreshcollage', \Stackoverfio\Simplegalleries\Console\RefreshGalleryCollage::class);
    }

    public function boot()
    {
        // 1) Hook per ottimizzare i file al create/update
        File::extend(function (File $model) {
            $model->bindEvent('model.afterCreate', function () use ($model) {
                \stackoverfio\Simplegalleries\Plugin::optimizeAttachment($model);
            });
            $model->bindEvent('model.afterUpdate', function () use ($model) {
                \stackoverfio\Simplegalleries\Plugin::optimizeAttachment($model);
            });
        });

        // 2) Scheduler per il refresh delle collage alle 4:00
        $this->app->booted(function () {
            $schedule = $this->app->make(\Illuminate\Console\Scheduling\Schedule::class);
            $schedule->command('simplegalleries:refresh-collage')->dailyAt('4:00');
        });
    }


    /**
     * Ridimensiona/ricomprime l'ORIGINALE se:
     * - è un'immagine
     * - è allegata a Gallery (attachMany 'images')
     * - non già ottimizzata
     */
    public static function optimizeAttachment(\System\Models\File $file): void
        {
            try {
                // Filtri: solo immagini del campo 'images' sul modello Gallery
                if (strpos((string)$file->content_type, 'image/') !== 0) return;
                if ($file->attachment_type !== \stackoverfio\Simplegalleries\Models\Gallery::class) return;
                if ($file->field !== 'images') return;

                // Evita doppio lavoro
                $data = $file->data ?? [];
                if (!empty($data['optimized'])) return;

                $path = $file->getLocalPath();
                if (!$path || !is_file($path)) return;

                // Parametri (puoi cambiarli)
                $maxSide = 2560;   // lato max (px)
                $jpgQual = 82;     // qualità JPG 0..100
                $pngComp = 8;      // compressione PNG 0..9

                // Rileva estensione/mime
                $ext  = strtolower((string)$file->getExtension());
                $mime = (string)$file->content_type;

                // Crea risorsa sorgente
                if (in_array($ext, ['jpg','jpeg']) || $mime === 'image/jpeg') {
                    $src = @imagecreatefromjpeg($path);
                    $isJpeg = true; $isPng = false;
                } elseif ($ext === 'png' || $mime === 'image/png') {
                    $src = @imagecreatefrompng($path);
                    $isJpeg = false; $isPng = true;
                } else {
                    // gif/webp/altro: esci senza modificare (oppure gestiscili se vuoi)
                    return;
                }
                if (!$src) return;

                $width  = imagesx($src);
                $height = imagesy($src);

                // Orientamento EXIF (solo JPEG se funzione disponibile)
                if ($isJpeg && function_exists('exif_read_data')) {
                    $exif = @exif_read_data($path);
                    $orientation = isset($exif['Orientation']) ? (int)$exif['Orientation'] : 0;
                    switch ($orientation) {
                        case 3: // 180
                            $src = imagerotate($src, 180, 0);
                            $width = imagesx($src); $height = imagesy($src);
                            break;
                        case 6: // 90 cw
                            $src = imagerotate($src, -90, 0);
                            $width = imagesx($src); $height = imagesy($src);
                            break;
                        case 8: // 90 ccw
                            $src = imagerotate($src, 90, 0);
                            $width = imagesx($src); $height = imagesy($src);
                            break;
                    }
                }

                // Calcola dimensioni target (mantiene proporzioni, no upsize)
                $scale = 1.0;
                if ($width > $maxSide || $height > $maxSide) {
                    $scale = min($maxSide / $width, $maxSide / $height);
                }
                $newW = (int)floor($width  * $scale);
                $newH = (int)floor($height * $scale);
                if ($newW < 1) $newW = 1;
                if ($newH < 1) $newH = 1;

                // Crea canvas destinazione
                $dst = imagecreatetruecolor($newW, $newH);

                // Gestione PNG trasparente
                if ($isPng) {
                    imagealphablending($dst, false);
                    imagesavealpha($dst, true);
                    $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
                    imagefilledrectangle($dst, 0, 0, $newW, $newH, $transparent);
                }

                // Ridimensiona
                imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $width, $height);

                // Scrive sul file originale (re-encode)
                if ($isJpeg) {
                    // Rimuove i metadati (EXIF) ricomprimendo
                    imagejpeg($dst, $path, $jpgQual);
                } elseif ($isPng) {
                    imagepng($dst, $path, $pngComp);
                }

                // Ripulisci
                imagedestroy($dst);
                imagedestroy($src);

                // Aggiorna dimensione e marca come ottimizzato
                $file->file_size = @filesize($path) ?: $file->file_size;
                $data['optimized'] = true;
                $file->data = $data;
                $file->saveQuietly();
            } catch (\Throwable $e) {
                \Log::warning('[SimpleGalleries] optimizeAttachment error: ' . $e->getMessage());
            }
        }


        public function registerComponents()
        {
            return [
                \stackoverfio\Simplegalleries\Components\GridGalleryAll::class     => 'sgGridAll',
                \stackoverfio\Simplegalleries\Components\GalleryCollageHero::class => 'sgCollageHero',
                \stackoverfio\Simplegalleries\Components\MobileHubGalleryAll::class => 'sgMobileHub',
                \stackoverfio\Simplegalleries\Components\GalleriesList::class => 'sgGalleries',
            ];
        }


    public function registerSettings() {}


    public function registerPermissions()
    {
        return [
            'stackoverfio.simplegalleries.access_galleries' => [
                'tab'   => 'Simple Galleries',
                'label' => 'Accedi alle gallerie',
            ],
        ];
    }


}

<?php namespace Stackoverfio\Simplegalleries\Console;

use Illuminate\Console\Command;
use Stackoverfio\Simplegalleries\Models\Gallery;
use Cache;

class RefreshGalleryCollage extends Command
{
    /**
     * Nome del comando
     */
    protected $name = 'simplegalleries:refresh-collage';

    /**
     * Descrizione
     */
    protected $description = 'Rigenera i set casuali per i collage hero di ogni galleria';

    public function handle()
    {
        $count = 18; // quante foto usare per il collage
        $galleries = Gallery::all();

        foreach ($galleries as $gallery) {
            $all = $gallery->images;
            if ($all->isEmpty()) continue;

            // prendo N immagini random
            $items = $all->shuffle()->take($count)->pluck('id')->toArray();

            // salvo in cache per 24 ore (fino alla prossima rigenerazione)
            Cache::put('sgCollageHero_'.$gallery->id, $items, now()->addDay());

            $this->info("✅ Collage aggiornato per galleria ID {$gallery->id} ({$gallery->title}) con ".count($items)." foto");
        }
    }
}

<?php namespace stackoverfio\Simplegalleries\Components;

use Cms\Classes\ComponentBase;
use stackoverfio\Simplegalleries\Models\Gallery;
use System\Models\File as SystemFile;

class GridGalleryAll extends ComponentBase
{
    public $gallery;

    public function componentDetails()
    {
        return [
            'name'        => 'Grid Gallery (tutto)',
            'description' => 'Griglia ordinata (tile uniformi) che carica tutte le foto in una volta. WebP + JPG, lightbox opzionale.'
        ];
    }

    public function defineProperties()
    {
        return [
            'galleryId'   => ['title'=>'Galleria','type'=>'dropdown'],

            // Layout
            'gap'        => ['title'=>'Gap (px)','type'=>'string','default'=>'12'],
            'tileRatio'  => [
                'title'=>'Rapporto tile',
                'type'=>'dropdown','default'=>'3:2',
                'options'=>['3:2'=>'3:2','4:3'=>'4:3','16:9'=>'16:9','1:1'=>'1:1']
            ],

            // Thumbs (solo larghezza, l’altezza è gestita dall’aspect-ratio)
            'thumbWidth'  => ['title'=>'Larghezza thumb base','type'=>'string','default'=>'480'],
            'mode'        => [
                'title'=>'Modalità resize','type'=>'dropdown','default'=>'auto',
                'options'=>['auto'=>'auto','fit'=>'fit','crop'=>'crop','exact'=>'exact','portrait'=>'portrait','landscape'=>'landscape']
            ],
            'quality'     => ['title'=>'Qualità JPG/WebP','type'=>'string','default'=>'85'],

            // UX
            'showCaptions'=> ['title'=>'Mostra didascalie','type'=>'checkbox','default'=>'true'],
            'lightbox'    => ['title'=>'Lightbox','type'=>'checkbox','default'=>'true'],
            // Larghezza minima “card” per l’auto-fill
            'minTile'     => ['title'=>'Larghezza minima tile (px)','type'=>'string','default'=>'220'],
        ];
    }

    public function getGalleryIdOptions()
    {
        return Gallery::orderBy('title')->pluck('title','id')->toArray();
    }

    public function onRun()
    {
        $id = (int)$this->property('galleryId');
        $this->gallery = $id ? Gallery::find($id) : null;

        $this->page['gallery'] = $this->gallery;

        // thumbs
        $this->page['w'] = (int)$this->property('thumbWidth');
        $q   = (int)$this->property('quality');
        $mod = $this->property('mode');
        $this->page['thumbWebp'] = ['mode'=>$mod,'quality'=>$q,'extension'=>'webp'];
        $this->page['thumbJpg']  = ['mode'=>$mod,'quality'=>$q,'extension'=>'jpg'];

        // layout / UX
        $this->page['gap']         = (int)$this->property('gap');
        $this->page['minTile']     = (int)$this->property('minTile');
        $this->page['showCaptions']= (bool)$this->property('showCaptions');
        $this->page['useLightbox'] = (bool)$this->property('lightbox');

        // aspect-ratio CSS
        $this->page['ratio'] = $this->property('tileRatio'); // es. "3:2"

        // tutte le immagini in ordine stabile
        $this->page['items'] = $this->imagesQuery()->get();

        // sizes – semplice, coerente con auto-fill
        $this->page['sizes'] = '(min-width: 992px) 25vw, (min-width: 768px) 33vw, (min-width: 576px) 50vw, 100vw';
    }

    protected function imagesQuery()
    {
        if (!$this->gallery) return SystemFile::whereRaw('1=0');
        return $this->gallery->images()
            ->orderBy('system_files.sort_order','asc')
            ->orderBy('system_files.id','asc');
    }
}

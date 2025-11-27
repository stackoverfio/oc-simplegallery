<?php namespace stackoverfio\Simplegalleries\Components;

use Cms\Classes\ComponentBase;
use stackoverfio\Simplegalleries\Models\Gallery;

class GalleryCollageHero extends ComponentBase
{
    public $gallery;
    public $items;

    public function componentDetails()
    {
        return [
            'name'        => 'Gallery Collage Hero',
            'description' => 'Hero collage di foto con titolo outline e CTA, shuffle ad ogni pagina.'
        ];
    }

    public function defineProperties()
    {
        return [
            'galleryId' => [
                'title'   => 'Galleria',
                'type'    => 'dropdown'
            ],
            'count' => [
                'title'   => 'Quante foto nel collage',
                'type'    => 'string',
                'default' => '18'
            ],
            'thumbWidth' => [
                'title'   => 'Larghezza thumb base',
                'type'    => 'string',
                'default' => '420'
            ],
            'quality' => [
                'title'   => 'Qualità JPG/WebP',
                'type'    => 'string',
                'default' => '82'
            ],
            'mode' => [
                'title'   => 'Modalità resize',
                'type'    => 'dropdown', 'default' => 'auto',
                'options' => ['auto'=>'auto','fit'=>'fit','crop'=>'crop','exact'=>'exact','portrait'=>'portrait','landscape'=>'landscape']
            ],
            // Testi / CTA
            'titleText' => [
                'title' => 'Titolo (lascia vuoto per usare il titolo della galleria)',
                'type'  => 'string',
                'default' => ''
            ],
            'subtitle' => [
                'title' => 'Sottotitolo',
                'type'  => 'string',
                'default' => 'Le foto ufficiali sono online'
            ],
            'ctaText' => [
                'title' => 'Testo pulsante',
                'type'  => 'string',
                'default' => 'VAI ALLA GALLERY'
            ],
            'ctaUrl' => [
                'title' => 'URL pulsante (pagina CMS o link assoluto)',
                'type'  => 'string',
                'default' => 'galleria'
            ],
            // Stile
            'height' => [
                'title' => 'Altezza hero (px su desktop)',
                'type'  => 'string',
                'default' => '520'
            ],
            'overlay' => [
                'title' => 'Intensità overlay (0-1)',
                'type'  => 'string',
                'default' => '0.25'
            ],
            'stroke' => [
                'title' => 'Spessore outline titolo (px)',
                'type'  => 'string',
                'default' => '2'
            ],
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

        $w   = (int)$this->property('thumbWidth');
        $q   = (int)$this->property('quality');
        $mod =        $this->property('mode');

        $this->page['gallery']    = $this->gallery;
        $this->page['w']          = $w;
        $this->page['thumbWebp']  = ['mode'=>$mod,'quality'=>$q,'extension'=>'webp'];
        $this->page['thumbJpg']   = ['mode'=>$mod,'quality'=>$q,'extension'=>'jpg'];

        $this->page['heroH']      = (int)$this->property('height');
        $this->page['overlay']    = (float)$this->property('overlay');
        $this->page['stroke']     = (int)$this->property('stroke');

        $this->page['titleText']  = trim($this->property('titleText')) ?: ($this->gallery ? $this->gallery->title : 'Gallery');
        $this->page['subtitle']   = $this->property('subtitle');
        $this->page['ctaText']    = $this->property('ctaText');
        $this->page['ctaUrl']     = $this->property('ctaUrl');

        $this->page['items'] = $this->randomItems();
    }

    protected function randomItems()
{
    if (!$this->gallery) return collect();

    // Recupera ID dalla cache
    $ids = \Cache::get('sgCollageHero_'.$this->gallery->id);

    if ($ids && is_array($ids)) {
        return $this->gallery->images()->whereIn('id', $ids)->get();
    }

    // fallback se cache vuota
    $all = $this->gallery->images()->get();
    return $all->shuffle()->take(18);
}


}

<?php namespace stackoverfio\Simplegalleries\Components;

use Cms\Classes\ComponentBase;
use stackoverfio\Simplegalleries\Models\Gallery;

class MobileHubGalleryAll extends ComponentBase
{
    public $gallery;

    public function componentDetails()
    {
        return [
            'name'        => 'Mobile Hub Gallery All',
            'description' => 'Tutte le foto in griglia mobile-friendly, con progressive loading (blur).'
        ];
    }

    public function defineProperties()
    {
        return [
            'galleryId' => ['title'=>'Galleria','type'=>'dropdown'],
            'gap'       => ['title'=>'Gap (px)','type'=>'string','default'=>'6'],
            'thumbWidth'=> ['title'=>'Larghezza thumb base','type'=>'string','default'=>'360'],
            'quality'   => ['title'=>'Qualità JPG/WebP','type'=>'string','default'=>'82'],
            'mode'      => [
                'title'=>'Modalità resize','type'=>'dropdown','default'=>'auto',
                'options'=>[
                    'auto'=>'auto','fit'=>'fit','crop'=>'crop',
                    'exact'=>'exact','portrait'=>'portrait','landscape'=>'landscape'
                ]
            ],
            'showCaptions'=> ['title'=>'Mostra didascalie','type'=>'checkbox','default'=>'false'],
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

        $w   = (int)$this->property('thumbWidth');
        $q   = (int)$this->property('quality');
        $mod = $this->property('mode');

        $this->page['w'] = $w;
        $this->page['thumbWebp'] = ['mode'=>$mod,'quality'=>$q,'extension'=>'webp'];
        $this->page['thumbJpg']  = ['mode'=>$mod,'quality'=>$q,'extension'=>'jpg'];
        $this->page['gap'] = (int)$this->property('gap');
        $this->page['showCaptions'] = (bool)$this->property('showCaptions');

        $this->page['items'] = $this->gallery ? $this->gallery->images()->orderBy('sort_order','asc')->get() : collect();
    }
}

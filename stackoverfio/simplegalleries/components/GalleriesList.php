<?php namespace stackoverfio\Simplegalleries\Components;

use Cms\Classes\ComponentBase;
use Cms\Classes\Page;
use stackoverfio\Simplegalleries\Models\Gallery;

class GalleriesList extends ComponentBase
{
    /**
     * Collezione di gallerie disponibile in Twig come "galleries"
     * @var \Illuminate\Support\Collection|\Illuminate\Pagination\LengthAwarePaginator
     */
    public $galleries;

    public function componentDetails()
    {
        return [
            'name'        => 'Elenco Gallerie',
            'description' => 'Mostra tutte le gallerie in una griglia di card.'
        ];
    }

    public function defineProperties()
    {
        return [
            'galleryPage' => [
                'title'       => 'Pagina dettaglio galleria',
                'description' => 'Pagina CMS che mostra una singola galleria (con parametro slug).',
                'type'        => 'dropdown',
                'default'     => 'gallery',
            ],
            'perPage' => [
                'title'       => 'Gallerie per pagina (0 = tutte)',
                'description' => 'Lascia 0 per mostrare tutte le gallerie senza paginazione.',
                'type'        => 'string',
                'default'     => '0',
            ],
            'sortOrder' => [
                'title'       => 'Ordinamento',
                'type'        => 'dropdown',
                'default'     => 'created_at desc',
                'options'     => [
                    'created_at desc' => 'Più recenti prima',
                    'created_at asc'  => 'Più vecchie prima',
                    'title asc'       => 'Titolo A-Z',
                    'title desc'      => 'Titolo Z-A',
                ],
            ],
        ];
    }

    public function getGalleryPageOptions()
    {
        return Page::sortBy('baseFileName')->lists('baseFileName', 'baseFileName');
    }

    public function onRun()
    {
        $this->galleries = $this->loadGalleries();

        $this->page['galleries']   = $this->galleries;
        $this->page['galleryPage'] = $this->property('galleryPage');
    }

    /**
     * Carica tutte le gallerie, con eventuale paginazione.
     */
    protected function loadGalleries()
    {
        $query = Gallery::query();

        // Se in futuro aggiungi un flag tipo "is_published", qui potresti filtrare
        // $query->where('is_published', true);

        // Ordinamento
        $sort = $this->property('sortOrder');
        if ($sort) {
            [$field, $direction] = array_pad(explode(' ', $sort), 2, 'desc');
            $query->orderBy($field, $direction ?: 'desc');
        }

        // Paginazione
        $perPage = (int) $this->property('perPage');
        if ($perPage > 0) {
            $page = (int) input('page', 1);
            return $query->paginate($perPage, $page);
        }

        return $query->get();
    }
}

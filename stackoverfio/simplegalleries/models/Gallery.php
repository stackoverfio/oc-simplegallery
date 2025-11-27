<?php namespace stackoverfio\Simplegalleries\Models;

use Model;

class Gallery extends Model
{
    use \October\Rain\Database\Traits\Validation;

    public $table = 'stackoverfio_simplegalleries_galleries';

    public $rules = [
        'title' => 'required',
        'slug'  => 'required|unique:stackoverfio_simplegalleries_galleries',
    ];

    // Multi-upload
    public $attachMany = [
        'images' => \System\Models\File::class,
    ];

    /**
     * Dopo il salvataggio, ottimizza tutti i file (anche quelli in deferred binding).
     */
    public function afterSave()
{
    $sessionKey = post('_session_key') ?: request()->header('X-OCTOBER-SESSION-KEY');

    $files = $this->images ? $this->images->collect() : collect();

    if ($sessionKey) {
        $deferred = $this->images()->withDeferred($sessionKey)->get();
        if ($deferred->count()) {
            $files = $files->merge($deferred);
        }
    }

    foreach ($files as $file) {
        \stackoverfio\Simplegalleries\Plugin::optimizeAttachment($file);
    }
}

}

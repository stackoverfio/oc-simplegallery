<?php namespace stackoverfio\Simplegalleries\Models;

use Model;

/**
 * Model
 */
class Photo extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sortable; // per drag&drop

    /**
     * @var bool timestamps are disabled.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    /**
     * @var string table in the database used by the model.
     */
    public $table = 'stackoverfio_simplegalleries_photos';

    /**
     * @var array rules for validation.
     */
    public $rules = [
    ];

    public $belongsTo = [
        'gallery' => [\Stackoverfio\SimpleGalleries\Models\Gallery::class]
    ];

    public $attachOne = [
        'image' => \System\Models\File::class
    ];

    public $sortable = true;

}


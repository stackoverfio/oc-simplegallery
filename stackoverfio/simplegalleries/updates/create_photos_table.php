<?php namespace Stackoverfio\SimpleGalleries\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

return new class extends Migration
{
    public function up()
    {
        Schema::create('stackoverfio_simplegalleries_photos', function($table) {
            $table->id();
            $table->unsignedBigInteger('gallery_id')->index();
            $table->string('title')->nullable();
            $table->text('caption')->nullable();
            $table->integer('sort_order')->default(0)->index();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('stackoverfio_simplegalleries_photos');
    }
};

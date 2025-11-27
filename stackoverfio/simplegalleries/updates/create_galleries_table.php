<?php namespace Stackoverfio\SimpleGalleries\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

return new class extends Migration
{
    public function up()
    {
        Schema::create('stackoverfio_simplegalleries_galleries', function($table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('stackoverfio_simplegalleries_galleries');
    }
};

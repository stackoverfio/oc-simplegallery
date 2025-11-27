<?php namespace stackoverfio\Simplegalleries\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('stackoverfio_simplegalleries_galleries', 'photos')) {
            Schema::table('stackoverfio_simplegalleries_galleries', function($table) {
                $table->longText('photos')->nullable(); // JSON del repeater
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('stackoverfio_simplegalleries_galleries', 'photos')) {
            Schema::table('stackoverfio_simplegalleries_galleries', function($table) {
                $table->dropColumn('photos');
            });
        }
    }
};

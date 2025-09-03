<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('station_characteristics_topography_bathymetry', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_station');
            $table->unsignedBigInteger('local_topo');
            $table->unsignedBigInteger('rel_elevation');
            $table->unsignedBigInteger('topo_context');
            $table->unsignedBigInteger('altitude_depth');
            $table->datetime('from');
            $table->unsignedBigInteger('created_by');
            $table->datetime('date_created');
            $table->unsignedBigInteger('updated_by');
            $table->datetime('last_updated');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('station_characteristics_topography_bathymetry');
    }
};

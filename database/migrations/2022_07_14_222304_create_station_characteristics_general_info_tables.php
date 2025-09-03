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
        Schema::create('station_characteristics_general_info', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_station');
            $table->string('name');
            $table->datetime('date_established');
            $table->datetime('date_closed');
            $table->unsignedBigInteger('station_type');
            $table->string('wmo_id');
            $table->string('wigos_id');
            $table->unsignedBigInteger('wmo_region');
            $table->unsignedBigInteger('region');
            $table->unsignedBigInteger('provinsi');
            $table->unsignedBigInteger('kabupaten');
            $table->unsignedBigInteger('kecamatan');
            $table->unsignedBigInteger('kelurahan');
            $table->string('alamat');
            $table->string('site_url');
            $table->string('other_url');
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
        Schema::dropIfExists('station_characteristics_general_info');
    }
};

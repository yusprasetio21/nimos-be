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
        Schema::create('station_characteristics_network_aff', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_station');
            $table->unsignedBigInteger('network');
            $table->string('id_prog_specific');
            $table->unsignedBigInteger('affiliation_status');
            $table->unsignedBigInteger('declared_status');
            $table->unsignedBigInteger('assessed_status');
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
        Schema::dropIfExists('station_characteristics_network_aff');
    }
};

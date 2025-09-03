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
        Schema::create('station_characteristics_station_platform_event_logbook', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_station');
            $table->datetime('from');
            $table->datetime('to');
            $table->unsignedBigInteger('event');
            $table->string('description');
            $table->string('author');
            $table->string('online_ref');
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
        Schema::dropIfExists('station_characteristics_station_platform_event_logbook');
    }
};

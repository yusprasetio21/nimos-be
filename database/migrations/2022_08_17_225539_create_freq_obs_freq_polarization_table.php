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
        Schema::create('freq_obs_freq_polarization', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_inst_charc_ref');
            $table->unsignedBigInteger('use_of_freq');
            $table->string('frequency');
            $table->unsignedBigInteger('frequency_unit');
            $table->string('bandwidth');
            $table->unsignedBigInteger('bandwidth_unit');
            $table->unsignedBigInteger('transmission_mode');
            $table->unsignedBigInteger('polarization');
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
        Schema::dropIfExists('freq_obs_freq_polarization');
    }
};

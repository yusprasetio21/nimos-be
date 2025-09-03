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
        Schema::create('inst_charc_ref', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('instrument');
            $table->unsignedBigInteger('manufacturer');
            $table->unsignedBigInteger('model');
            $table->string('serial_number');
            $table->unsignedBigInteger('obs_method');
            $table->string('method_details');
            $table->string('method_comments');
            $table->string('firmware');
            $table->string('instspec_obs_range');
            $table->string('instspec_rel_uncertainty');
            $table->string('instspec_abs_uncertainty');
            $table->string('instspec_drift_per_unit_time');
            $table->string('instspec_spec_url');
            $table->unsignedBigInteger('instspec_uncertainty_eval_proc');
            $table->string('comments');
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
        Schema::dropIfExists('inst_charc_ref');
    }
};

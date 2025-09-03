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
        Schema::create('deploy_geninfo_ref', function (Blueprint $table) {
            $table->id();
            $table->datetime('deployment_made_to');
            $table->unsignedBigInteger('source_obs');
            $table->string('distance_from_reference_surface_m');
            $table->unsignedBigInteger('type_of_reference_surface');
            $table->unsignedBigInteger('exposure_of_instrument');
            $table->string('configuration_of_instrument');
            $table->unsignedBigInteger('representativeness_of_obs');
            $table->unsignedBigInteger('measurement_leader');
            $table->unsignedBigInteger('organization');
            $table->boolean('near_real_time');
            $table->string('near_real_time_url');
            $table->unsignedBigInteger('data_centre');
            $table->unsignedBigInteger('data_communication_method');
            $table->string('instrument_qaqc_schedule');
            $table->string('maintenance_schedule');
            $table->boolean('certified_obs');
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
        Schema::dropIfExists('deploy_geninfo_ref');
    }
};

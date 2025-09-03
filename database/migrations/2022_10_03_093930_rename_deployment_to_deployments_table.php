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
        Schema::dropIfExists('deployment');
        Schema::create('deployments', function (Blueprint $table) {
            $table->id();
            $table->date('from');
            $table->date('to')->nullable();
            $table->foreignId('observation_id')->constrained('observations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('source_of_observation_id')->nullable()->constrained('source_of_observations')->onUpdate('cascade')->onDelete('cascade');
            $table->integer('distance')->nullable();
            $table->foreignId('reference_surface_type_id')->nullable()->constrained('reference_surface_types')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('exposure_id')->nullable()->constrained('exposures')->onUpdate('cascade')->onDelete('cascade');
            $table->string('configuration')->nullable();
            $table->foreignId('representativeness_id')->nullable()->constrained('representativenesses')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('measurement_leader')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('organization_id')->nullable()->constrained('organizations')->onUpdate('cascade')->onDelete('cascade');
            $table->boolean('is_near_real_time')->default(false);
            $table->string('near_real_time_url')->nullable();
            $table->foreignId('data_centre_id')->nullable()->constrained('data_centres')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('data_communication_method_id')->nullable()->constrained('data_communication_methods')->onUpdate('cascade')->onDelete('cascade');
            $table->string('qaqc_schedule')->nullable();
            $table->string('maintenance_schedule')->nullable();
            $table->boolean('is_certified_observation')->default(false);
            $table->string('comments')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::table('data_generations', function ($table) {
            $table->foreign('deployment_id')->references('id')->on('deployments')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
};

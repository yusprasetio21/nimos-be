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
        Schema::dropIfExists('deploy_geninfo_ref_data_url');
        Schema::dropIfExists('deploy_geninfo_ref_photo');
        Schema::dropIfExists('deploy_geninfo_ref_application_area');
        Schema::dropIfExists('deploy_geninfo_ref');
        Schema::dropIfExists('measurement_lead');
        Schema::create('application_areas', function (Blueprint $table) {
            $table->id();
            $table->string('notation')->nullable();
            $table->json('name');
            $table->json('description')->nullable();
            $table->timestamps();
        });
        Schema::create('deployment_application_area', function (Blueprint $table) {
            $table->id();
            $table->foreignId('deployment_id')->constrained('deployments')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('application_area_id')->constrained('application_areas')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::create('data_urls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('deployment_id')->constrained('deployments')->onUpdate('cascade')->onDelete('cascade');
            $table->string('url')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::create('instrument_assigned_types', function (Blueprint $table) {
            $table->id();
            $table->string('notation')->nullable();
            $table->json('name');
            $table->json('description')->nullable();
            $table->timestamps();
        });
        Schema::create('manufacturers', function (Blueprint $table) {
            $table->id();
            $table->string('notation')->nullable();
            $table->json('name');
            $table->json('description')->nullable();
            $table->timestamps();
        });
        Schema::create('instrument_models', function (Blueprint $table) {
            $table->id();
            $table->string('notation')->nullable();
            $table->json('name');
            $table->json('description')->nullable();
            $table->timestamps();
        });
        Schema::create('manufacture_model', function (Blueprint $table) {
            $table->id();
            $table->foreignId('manufacturer_id')->constrained('manufacturers')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('instrument_model_id')->constrained('instrument_models')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::rename('uncertainty_eval_procs', 'uncertainty_estimate_procedures');
        Schema::table('freq_obs_freq_polarization', function (Blueprint $table) {
            $table->dropForeign('freq_obs_freq_polarization_id_inst_charc_ref_foreign');
        });
        Schema::table('freq_telco_freq', function (Blueprint $table) {
            $table->dropForeign('freq_telco_freq_id_inst_charc_ref_foreign');
        });
        Schema::table('maintenance_logbook', function (Blueprint $table) {
            $table->dropForeign('maintenance_logbook_id_inst_charc_ref_foreign');
        });
        Schema::table('quality_assurance_logbook', function (Blueprint $table) {
            $table->dropForeign('quality_assurance_logbook_id_inst_charc_ref_foreign');
        });
        Schema::dropIfExists('inst_charc_ref');
        Schema::create('instruments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('deployment_id')->nullable()->constrained('deployments')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('instrument_assigned_type_id')->nullable()->constrained('instrument_assigned_types')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('manufacturer_id')->nullable()->constrained('manufacturers')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('instrument_model_id')->nullable()->constrained('instrument_models')->onUpdate('cascade')->onDelete('cascade');
            $table->string('serial_number')->nullable();
            $table->foreignId('observing_method_id')->nullable()->constrained('observing_methods')->onUpdate('cascade')->onDelete('cascade');
            $table->string('method_details')->nullable();
            $table->string('method_comments')->nullable();
            $table->string('firmware_version')->nullable();
            $table->jsonb('specifications')->nullable();
            $table->string('comments')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::dropIfExists('instrument_operating_status');
        Schema::create('instrument_operating_status', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instrument_id')->constrained('instruments')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('operating_status_id')->nullable()->constrained('operating_statuses')->onUpdate('cascade')->onDelete('cascade');
            $table->date('from')->nullable();
            $table->date('to')->nullable();
            $table->timestamps();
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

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
        Schema::dropIfExists('freq_obs_freq_polarization');
        Schema::dropIfExists('freq_telco_freq');
        Schema::dropIfExists('use_of_freq_types');
        Schema::create('frequency_types', function (Blueprint $table) {
            $table->id();
            $table->string('notation');
            $table->json('name');
            $table->json('description');
            $table->timestamps();
        });

        Schema::dropIfExists('freq_unit_types');
        Schema::create('frequency_units', function (Blueprint $table) {
            $table->id();
            $table->string('value');
            $table->json('description');
            $table->timestamps();
        });

        Schema::create('observation_polarization_frequencies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instrument_id')->constrained('instruments')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('frequency_type_id')->nullable()->constrained('frequency_types')->onUpdate('cascade')->onDelete('cascade');
            $table->string('frequency');
            $table->foreignId('frequency_unit_id')->nullable()->constrained('frequency_units')->onUpdate('cascade')->onDelete('cascade');
            $table->string('bandwidth');
            $table->foreignId('bandwidth_unit_id')->nullable()->constrained('frequency_units')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('transmission_mode_id')->nullable()->constrained('transmission_modes')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('polarization_id')->nullable()->constrained('polarizations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('created_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('telecommunication_frequencies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instrument_id')->constrained('instruments')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('frequency_type_id')->nullable()->constrained('frequency_types')->onUpdate('cascade')->onDelete('cascade');
            $table->string('frequency');
            $table->foreignId('frequency_unit_id')->nullable()->constrained('frequency_units')->onUpdate('cascade')->onDelete('cascade');
            $table->string('bandwidth');
            $table->foreignId('bandwidth_unit_id')->nullable()->constrained('frequency_units')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('created_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::dropIfExists('quality_assurance_logbook');
        Schema::create('quality_assurance_logbooks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instrument_id')->constrained('instruments')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('control_location_id')->nullable()->constrained('control_locations')->onUpdate('cascade')->onDelete('cascade');
            $table->date('activity_date')->nullable();
            $table->foreignId('control_standard_id')->nullable()->constrained('control_standards')->onUpdate('cascade')->onDelete('cascade');
            $table->string('standard_name')->nullable();
            $table->string('standard_serial_number')->nullable();
            $table->foreignId('instrument_control_result_id')->nullable()->constrained('instrument_control_results')->onUpdate('cascade')->onDelete('cascade');
            $table->string('author')->nullable();
            $table->string('documentation_url')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::dropIfExists('maintenance_logbook');
        Schema::create('maintenance_logbooks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instrument_id')->constrained('instruments')->onUpdate('cascade')->onDelete('cascade');
            $table->date('maintenance_date')->nullable();
            $table->foreignId('maintenance_party')->nullable()->constrained('organizations')->onUpdate('cascade')->onDelete('cascade');
            $table->string('individual')->nullable();
            $table->string('description')->nullable();
            $table->string('author')->nullable();
            $table->string('documentation_url')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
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

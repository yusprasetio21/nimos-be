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
        Schema::create('reportings', function (Blueprint $table) {
            $table->id();
            $table->jsonb('schedule')->nullable();
            $table->string('observation_count')->nullable();
            $table->unsignedBigInteger('measurement_unit_id')->nullable();
            $table->unsignedBigInteger('data_policy_id')->nullable();
            $table->integer('spatial_reporting_interval')->nullable();
            $table->string('timeliness')->nullable();
            $table->unsignedBigInteger('timeliness_unit')->nullable();
            $table->string('numerical_resolution')->nullable();
            $table->unsignedBigInteger('level_of_data_id')->nullable();
            $table->unsignedBigInteger('data_format_id')->nullable();
            $table->string('data_format_version')->nullable();
            $table->string('reference_datum')->nullable();
            $table->unsignedBigInteger('reference_time_id')->nullable();
            $table->boolean('is_traceable')->default(false);
            $table->unsignedBigInteger('quality_flag_system_id')->nullable();
            $table->boolean('is_primary')->default(false);
            $table->unsignedBigInteger('timestamp_meaning_id')->nullable();
            $table->json('attribution')->nullable();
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
        Schema::dropIfExists('reportings');
    }
};

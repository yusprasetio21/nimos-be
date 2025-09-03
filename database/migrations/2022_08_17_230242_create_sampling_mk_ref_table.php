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
        Schema::create('samplings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sampling_strategy_id')->nullable();
            $table->integer('interval')->nullable();
            $table->unsignedBigInteger('interval_unit_id')->nullable();
            $table->integer('period')->nullable();
            $table->unsignedBigInteger('period_unit')->nullable();
            $table->float('spatial_sampling_resolution')->nullable();
            $table->unsignedBigInteger('sampling_procedure_id')->nullable();
            $table->string('sampling_procedure_description')->nullable();
            $table->unsignedBigInteger('sample_treatment_id')->nullable();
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
        Schema::dropIfExists('samplings');
    }
};

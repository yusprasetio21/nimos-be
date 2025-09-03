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
        Schema::dropIfExists('station_observation_programs');

        Schema::create('observation_station', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('observation_id')->constrained('observations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('station_id')->constrained('stations')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('observation_program', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('observation_id')->constrained('observations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('program_id')->constrained('programs')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('program_station', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('program_id')->constrained('programs')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('station_id')->constrained('stations')->onUpdate('cascade')->onDelete('cascade');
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
        Schema::dropIfExists('program_station');
        Schema::dropIfExists('observation_program');
        Schema::dropIfExists('observation_station');
        Schema::create('station_observation_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('station_id')->constrained('stations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('observation_id')->nullable()->constrained('observations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('program_id')->nullable()->constrained('programs')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('created_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
    }
};

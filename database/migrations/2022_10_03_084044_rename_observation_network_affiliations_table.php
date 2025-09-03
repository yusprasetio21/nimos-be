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
        Schema::dropIfExists('observation_network_affiliations');
        Schema::create('station_observation_network_affiliation', function (Blueprint $table) {
            $table->id();
            $table->foreignId('station_id')->constrained('stations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('observation_id')->nullable()->constrained('observations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('station_network_affiliation_id')->nullable()->constrained('station_network_affiliations')->onUpdate('cascade')->onDelete('cascade');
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

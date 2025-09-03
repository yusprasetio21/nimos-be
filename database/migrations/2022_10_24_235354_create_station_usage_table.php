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
        Schema::dropIfExists('station_geophysics');
        Schema::dropIfExists('station_network_affiliate_geophysics');
        Schema::dropIfExists('network_affiliation_types');
        Schema::dropIfExists('network_affiliation_geophysic_types');
        Schema::create('station_usage', function (Blueprint $table) {
            $table->id();
            $table->foreignId('station_id')->constrained('stations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('usage_id')->constrained('stations')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::create('station_coordinator', function (Blueprint $table) {
            $table->id();
            $table->foreignId('station_id')->constrained('stations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('coordinator_id')->constrained('stations')->onUpdate('cascade')->onDelete('cascade');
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
        Schema::dropIfExists('station_coordinator');
        Schema::dropIfExists('station_usage');
    }
};

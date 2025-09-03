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
        Schema::table('stations', function (Blueprint $table) {
            $table->foreignId('station_local_type_id')->nullable()->constrained('station_local_types')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('usage_type_id')->nullable()->constrained('usage_types')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('stations', function (Blueprint $table) {
            $table->dropForeign(['station_local_type_id']);
            $table->dropForeign(['usage_type_id']);
        });
    }
};

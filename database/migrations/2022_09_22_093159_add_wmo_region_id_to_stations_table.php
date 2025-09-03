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
            $table->foreignId('wmo_region_type_id')->nullable()->constrained('wmo_region_types')->onUpdate('cascade')->onDelete('cascade');
            $table->dropColumn('station_type');
            $table->foreignId('station_type_id')->nullable()->constrained('station_types')->onUpdate('cascade')->onDelete('cascade');
            $table->date('date_established')->nullable()->change();
            $table->date('date_closed')->nullable()->change();
            $table->string('wmo_id')->nullable()->change();
            $table->string('wigos_id')->nullable()->change();
            $table->string('site_url')->nullable()->change();
            $table->string('other_url')->nullable()->change();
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
            $table->dropForeign(['wmo_region_type_id']);
        });
    }
};

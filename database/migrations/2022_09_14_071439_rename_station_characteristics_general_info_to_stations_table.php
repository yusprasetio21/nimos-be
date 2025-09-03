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
        Schema::rename('station_characteristics_general_info', 'stations');
        Schema::table('stations', function (Blueprint $table) {
            $table->dropColumn('id_station');
            $table->dropColumn('wmo_region');
            $table->dropColumn('region');
            $table->dropColumn('provinsi');
            $table->dropColumn('kabupaten');
            $table->dropColumn('kecamatan');
            $table->dropColumn('kelurahan');
            $table->dropColumn('alamat');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Schema::table('station_characteristics_general_info', function (Blueprint $table) {
        //     //
        // });
    }
};

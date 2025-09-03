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
        Schema::table('instruments', function (Blueprint $table) {
            $table->dropForeign(['instrument_assigned_type_id']);
        });
        Schema::table('instruments', function (Blueprint $table) {
            $table->dropColumn('instrument_assigned_type_id');
        });
        Schema::dropIfExists('instrument_assigned_types');

        Schema::table('stations', function (Blueprint $table) {
            $table->dropColumn('wmo_id');
            $table->renameColumn('station_code', 'identifier');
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

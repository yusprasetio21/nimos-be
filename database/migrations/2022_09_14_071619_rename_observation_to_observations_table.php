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
        Schema::rename('observation', 'observations');
        Schema::table('observations', function (Blueprint $table) {
            $table->dropForeign('observation_id_station_foreign');
            $table->dropColumn('id_station');
            $table->dropColumn('date_created');
            $table->dropColumn('last_updated');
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
        // Schema::table('observation', function (Blueprint $table) {
        //     //
        // });
    }
};

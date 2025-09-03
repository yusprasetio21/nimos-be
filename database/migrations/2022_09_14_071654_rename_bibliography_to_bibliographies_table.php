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
        Schema::rename('bibliography', 'bibliographies');
        Schema::table('bibliographies', function (Blueprint $table) {
            $table->dropForeign('bibliography_id_station_foreign');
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
        // Schema::table('bibliography', function (Blueprint $table) {
        //     //
        // });
    }
};

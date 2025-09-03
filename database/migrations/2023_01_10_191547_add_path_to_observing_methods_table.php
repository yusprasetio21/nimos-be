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
        Schema::table('observing_methods', function (Blueprint $table) {
            $table->text('path')->nullable();
        });

        Schema::table('observed_variables', function (Blueprint $table) {
            $table->text('path')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('observing_methods', function (Blueprint $table) {
            $table->removeColumn('path');
        });

        Schema::table('observed_variables', function (Blueprint $table) {
            $table->removeColumn('path');
        });
    }
};

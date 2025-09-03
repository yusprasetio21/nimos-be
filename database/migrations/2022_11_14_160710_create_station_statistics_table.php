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
            $table->unsignedFloat('progress')->nullable();
            $table->string('max_level_of_exposure')->nullable();
            $table->unsignedInteger('total_instrument')->nullable();
        });

        Schema::table('parameter_states', function (Blueprint $table) {
            $table->string('classname');
            $table->string('column_name');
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
            $table->removeColumn('progress');
        });

        Schema::table('parameter_states', function (Blueprint $table) {
            $table->removeColumn('classname');
            $table->removeColumn('column_name');
        });
    }
};

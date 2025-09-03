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
        Schema::dropIfExists('parameter_states');
        Schema::table('parameter_texts', function (Blueprint $table) {
            $table->string('classname')->nullable();
            $table->string('column_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('parameter_texts', function (Blueprint $table) {
            $table->removeColumn('classname');
            $table->removeColumn('column_name');
        });
    }
};

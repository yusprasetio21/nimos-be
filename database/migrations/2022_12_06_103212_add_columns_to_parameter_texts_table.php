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
        Schema::table('parameter_texts', function (Blueprint $table) {
            $table->boolean('is_mandatory')->default(false);
            $table->boolean('is_visible')->default(false);
            $table->boolean('is_basic')->default(false);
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
            $table->removeColumn('is_basic');
            $table->removeColumn('is_visible');
            $table->removeColumn('is_basic');
        });
    }
};

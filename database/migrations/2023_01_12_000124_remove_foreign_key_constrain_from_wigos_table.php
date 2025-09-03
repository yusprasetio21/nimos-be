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
        Schema::table('wigos', function (Blueprint $table) {
            $table->dropForeign(['usage_type_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wigos', function (Blueprint $table) {
            $table->foreignId('usage_type_id')->constrained('usage_types')->onUpdate('cascade')->onDelete('cascade');
        });
    }
};

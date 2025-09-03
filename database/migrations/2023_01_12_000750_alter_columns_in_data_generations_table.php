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
        Schema::table('data_generations', function (Blueprint $table) {
            $table->date('from')->nullable()->change();
            $table->dropForeign(['sampling_id']);
            $table->dropForeign(['processing_id']);
            $table->dropForeign(['reporting_id']);
        });

        Schema::table('data_generations', function (Blueprint $table) {
            $table->unsignedBigInteger('sampling_id')->nullable()->change();
            $table->unsignedBigInteger('processing_id')->nullable()->change();
            $table->unsignedBigInteger('reporting_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('data_generations', function (Blueprint $table) {
            $table->unsignedBigInteger('sampling_id')->nullable(false)->change();
            $table->unsignedBigInteger('processing_id')->nullable(false)->change();
            $table->unsignedBigInteger('reporting_id')->nullable(false)->change();
        });

        Schema::table('data_generations', function (Blueprint $table) {
            $table->date('from')->nullable(false)->change();
            $table->foreignId('sampling_id')->constrained('samplings')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('processing_id')->constrained('processings')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('reporting_id')->constrained('reportings')->onUpdate('cascade')->onDelete('cascade');
        });
    }
};

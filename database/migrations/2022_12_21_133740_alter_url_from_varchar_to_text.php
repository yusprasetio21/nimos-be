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
        Schema::table('deployments', function (Blueprint $table) {
            $table->text('near_real_time_url')->nullable()->change();
        });

        Schema::table('maintenance_logbooks', function (Blueprint $table) {
            $table->text('documentation_url')->nullable()->change();
        });

        Schema::table('quality_assurance_logbooks', function (Blueprint $table) {
            $table->text('documentation_url')->nullable()->change();
        });

        Schema::table('processings', function (Blueprint $table) {
            $table->text('software_repository_url')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('processings', function (Blueprint $table) {
            $table->string('software_repository_url')->nullable()->change();
        });

        Schema::table('quality_assurance_logbooks', function (Blueprint $table) {
            $table->string('documentation_url')->nullable()->change();
        });

        Schema::table('maintenance_logbooks', function (Blueprint $table) {
            $table->string('documentation_url')->nullable()->change();
        });

        Schema::table('deployments', function (Blueprint $table) {
            $table->text('near_real_time_url')->nullable()->change();
        });
    }
};

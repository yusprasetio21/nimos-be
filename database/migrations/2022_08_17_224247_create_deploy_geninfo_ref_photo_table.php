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
        Schema::create('deploy_geninfo_ref_photo', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_deploy_geninfo_ref');
            $table->string('photo');
            $table->string('caption');
            $table->datetime('date_taken');
            $table->unsignedBigInteger('direction');
            $table->unsignedBigInteger('angle_of_view');
            $table->string('owner');
            $table->unsignedBigInteger('created_by');
            $table->datetime('date_created');
            $table->unsignedBigInteger('updated_by');
            $table->datetime('last_updated');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('deploy_geninfo_ref_photo');
    }
};

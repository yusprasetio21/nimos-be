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
        Schema::create('quality_assurance_logbook', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_inst_charc_ref');
            $table->unsignedBigInteger('location');
            $table->datetime('activity_date');
            $table->unsignedBigInteger('standard_type');
            $table->string('standard_name');
            $table->string('standard_sn');
            $table->unsignedBigInteger('activity_result');
            $table->string('author');
            $table->string('doc_url');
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
        Schema::dropIfExists('quality_assurance_logbook');
    }
};

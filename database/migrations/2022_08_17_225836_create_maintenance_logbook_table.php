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
        Schema::create('maintenance_logbook', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_inst_charc_ref');
            $table->datetime('maintenance_date');
            $table->unsignedBigInteger('maintenance_party');
            $table->string('individual');
            $table->string('description');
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
        Schema::dropIfExists('maintenance_logbook');
    }
};

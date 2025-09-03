<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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
        Schema::create('wigos', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('wigos_identifier')->default(0)->nullable();
            $table->unsignedInteger('issuer_identifier')->default(360)->nullable();
            $table->foreignId('usage_type_id')->nullable()->constrained('usage_types')->onUpdate('cascade')->onDelete('cascade');
            $table->unsignedInteger('sequence')->nullable();
            $table->timestamps();
        });

        DB::statement('ALTER TABLE stations ALTER COLUMN wigos_id TYPE integer USING (trim(wigos_id))::bigint');
        Schema::table('stations', function (Blueprint $table) {
            $table->foreign('wigos_id')->references('id')->on('wigos');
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
            $table->dropForeignId('wigos_id');
            $table->string('wigos_id')->nullable()->change();
        });
        Schema::dropIfExists('wigos');
    }
};

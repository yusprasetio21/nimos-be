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
        Schema::table('observations', function (Blueprint $table) {
            $table->dropForeign('observation_path_foreign');
            $table->dropForeign('observation_geometry_foreign');
            $table->dropForeign('observation_obs_method_foreign');
            $table->dropColumn('path');
            $table->dropColumn('obs_since');
            $table->dropColumn('geometry');
            $table->dropColumn('obs_method');
            $table->dropColumn(['created_by', 'updated_by', 'created_at', 'updated_at']);
        });

        Schema::table('observations', function (Blueprint $table) {
            $table->date('from')->nullable();
            $table->date('to')->nullable();
            $table->foreignId('station_id')->constrained('stations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('obs_param_id')->nullable()->constrained('obs_params')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('geometry_type_id')->nullable()->constrained('geometry_types')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('obs_method_id')->nullable()->constrained('observing_methods')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('created_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('observations', function (Blueprint $table) {
            //
        });
    }
};

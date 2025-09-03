<?php

use Illuminate\Database\Migrations\Migration;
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
        Schema::rename('observation_network_aff', 'observation_network_affiliations');
        Schema::table('observation_network_affiliations', function ($table) {
            $table->dropForeign('observation_network_aff_network_foreign');
            $table->dropColumn([
                'id_station',
                'path',
                'network',
                'created_by',
                'updated_by',
                'date_created',
                'last_updated',
            ]);
        });
        Schema::table('observation_network_affiliations', function ($table) {
            $table->foreignId('station_id')->constrained('stations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('observation_id')->constrained('observations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('station_network_affiliation_id')->nullable()->constrained('station_network_affiliations')->onUpdate('cascade')->onDelete('cascade');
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
        //
    }
};

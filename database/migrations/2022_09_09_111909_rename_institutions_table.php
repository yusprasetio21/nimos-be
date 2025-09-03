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
        Schema::disableForeignKeyConstraints();
        Schema::table('deploy_geninfo_ref', function (Blueprint $table) {
            $table->dropForeign('deploy_geninfo_ref_organization_foreign');
        });
        Schema::dropIfExists('organization');
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['institution_id']);
            $table->dropColumn('institution_id');
        });
        Schema::dropIfExists('institutions');
        Schema::create('organizations', function (Blueprint $table) {
            $table->id();
            $table->string('long_name');
            $table->string('short_name')->nullable();
            $table->string('url')->nullable();
            $table->foreignId('country_id')->nullable()->constrained('countries')->onUpdate('cascade')->onDelete('cascade');
            $table->integer('category')->nullable();
            $table->boolean('is_active')->default(false);
            $table->boolean('is_oscar')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::table('processings', function ($table) {
            $table->foreign('processing_centre')->references('id')->on('organizations');
        });
        Schema::enableForeignKeyConstraints();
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

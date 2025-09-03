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
        Schema::create('parameter_texts', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->json('name')->nullable();
            $table->json('tooltip')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::create('parameter_states', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parameter_text_id')->constrained('parameter_texts')->onUpdate('cascade')->onDelete('cascade');
            $table->boolean('is_visible')->default(false);
            $table->boolean('is_basic')->default(false);
            $table->boolean('is_mandatory')->default(false);
            $table->boolean('is_in_progress')->default(false);
            $table->foreignId('usage_type_id')->constrained('usage_types')->onUpdate('cascade')->onDelete('cascade');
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
        Schema::dropIfExists('parameter_states');
    }
};

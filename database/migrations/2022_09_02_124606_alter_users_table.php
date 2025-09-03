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
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'notlp')) {
                $table->dropColumn('notlp');
            }

            if (Schema::hasColumn('users', 'kategori_id')) {
                $table->renameColumn('kategori_id', 'category');
            }

            if (Schema::hasColumn('users', 'instansi_id')) {
                $table->dropColumn('instansi_id');
                $table->foreignId('institution_id')->nullable()->constrained('institutions')->onUpdate('cascade')->onDelete('cascade');
            }

            if (Schema::hasColumn('users', 'email_instansi')) {
                $table->dropColumn('email_instansi');
            }

            if (Schema::hasColumn('users', 'file')) {
                $table->dropColumn('file');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Schema::table('users', function (Blueprint $table) {
        //     //
        // });
    }
};

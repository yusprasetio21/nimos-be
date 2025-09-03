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
        Schema::table('institutions', function (Blueprint $table) {
            if (Schema::hasColumn('institutions', 'kategori_id')) {
                $table->renameColumn('kategori_id', 'category');
            }

            if (Schema::hasColumn('institutions', 'address')) {
                $table->dropColumn('address');
            }

            if (Schema::hasColumn('institutions', 'notlp')) {
                $table->dropColumn('notlp');
            }

            if (Schema::hasColumn('institutions', 'pic_contact')) {
                $table->dropColumn('pic_contact');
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
        // Schema::table('institutions', function (Blueprint $table) {
        //     //
        // });
    }
};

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
        Schema::table('pengaduans', function (Blueprint $table) {
            if (! Schema::hasColumn('pengaduans', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable()->after('alamat');
            }

            if (! Schema::hasColumn('pengaduans', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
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
        Schema::table('pengaduans', function (Blueprint $table) {
            if (Schema::hasColumn('pengaduans', 'longitude')) {
                $table->dropColumn('longitude');
            }

            if (Schema::hasColumn('pengaduans', 'latitude')) {
                $table->dropColumn('latitude');
            }
        });
    }
};

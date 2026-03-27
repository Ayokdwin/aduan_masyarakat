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
        Schema::table('pengaduans', function (Blueprint $table) {
            if (! Schema::hasColumn('pengaduans', 'nama')) {
                $table->string('nama')->after('tgl_pengaduan');
            }

            if (! Schema::hasColumn('pengaduans', 'alamat')) {
                $table->string('alamat')->after('nik');
            }
        });

        DB::statement("ALTER TABLE pengaduans MODIFY status ENUM('proses','selesai') NOT NULL DEFAULT 'proses'");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pengaduans', function (Blueprint $table) {
            if (Schema::hasColumn('pengaduans', 'alamat')) {
                $table->dropColumn('alamat');
            }

            if (Schema::hasColumn('pengaduans', 'nama')) {
                $table->dropColumn('nama');
            }
        });

        DB::statement("ALTER TABLE pengaduans MODIFY status ENUM('proses','selesai') NOT NULL");
    }
};

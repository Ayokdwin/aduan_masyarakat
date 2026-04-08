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
            if (! Schema::hasColumn('pengaduans', 'judul_laporan')) {
                $table->string('judul_laporan')->nullable()->after('nama');
            }

            if (! Schema::hasColumn('pengaduans', 'kategori')) {
                $table->string('kategori')->nullable()->after('alamat');
            }

            if (! Schema::hasColumn('pengaduans', 'tanggal_kejadian')) {
                $table->date('tanggal_kejadian')->nullable()->after('kategori');
            }

            if (! Schema::hasColumn('pengaduans', 'email')) {
                $table->string('email')->nullable()->after('nik');
            }

            if (! Schema::hasColumn('pengaduans', 'no_hp')) {
                $table->string('no_hp', 20)->nullable()->after('email');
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
            foreach (['no_hp', 'email', 'tanggal_kejadian', 'kategori', 'judul_laporan'] as $column) {
                if (Schema::hasColumn('pengaduans', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

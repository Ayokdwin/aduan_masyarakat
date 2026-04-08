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
            if (! Schema::hasColumn('pengaduans', 'provinsi')) {
                $table->string('provinsi')->nullable()->after('alamat');
            }

            if (! Schema::hasColumn('pengaduans', 'kabupaten_kota')) {
                $table->string('kabupaten_kota')->nullable()->after('provinsi');
            }

            if (! Schema::hasColumn('pengaduans', 'kecamatan')) {
                $table->string('kecamatan')->nullable()->after('kabupaten_kota');
            }

            if (! Schema::hasColumn('pengaduans', 'kelurahan')) {
                $table->string('kelurahan')->nullable()->after('kecamatan');
            }

            if (! Schema::hasColumn('pengaduans', 'rt')) {
                $table->string('rt', 3)->nullable()->after('kelurahan');
            }

            if (! Schema::hasColumn('pengaduans', 'rw')) {
                $table->string('rw', 3)->nullable()->after('rt');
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
            foreach (['rw', 'rt', 'kelurahan', 'kecamatan', 'kabupaten_kota', 'provinsi'] as $column) {
                if (Schema::hasColumn('pengaduans', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            if (!Schema::hasColumn('rentals', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable()->after('alamat');
            }
            if (!Schema::hasColumn('rentals', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            }
            if (!Schema::hasColumn('rentals', 'provinsi')) {
                $table->string('provinsi', 80)->nullable()->after('longitude');
            }
            if (!Schema::hasColumn('rentals', 'kabupaten')) {
                $table->string('kabupaten', 80)->nullable()->after('provinsi');
            }
            if (!Schema::hasColumn('rentals', 'kecamatan')) {
                $table->string('kecamatan', 80)->nullable()->after('kabupaten');
            }
            if (!Schema::hasColumn('rentals', 'kelurahan')) {
                $table->string('kelurahan', 80)->nullable()->after('kecamatan');
            }
            if (!Schema::hasColumn('rentals', 'detail_alamat')) {
                $table->string('detail_alamat', 180)->nullable()->after('kelurahan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $cols = array_filter(
                ['latitude', 'longitude', 'provinsi', 'kabupaten', 'kecamatan', 'kelurahan', 'detail_alamat'],
                fn ($c) => Schema::hasColumn('rentals', $c)
            );
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};

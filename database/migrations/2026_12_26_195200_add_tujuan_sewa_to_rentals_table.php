<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('rentals', 'tujuan_sewa')) {
            Schema::table('rentals', function (Blueprint $table) {
                $table->string('tujuan_sewa', 120)->nullable()->after('alamat');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('rentals', 'tujuan_sewa')) {
            Schema::table('rentals', function (Blueprint $table) {
                $table->dropColumn('tujuan_sewa');
            });
        }
    }
};

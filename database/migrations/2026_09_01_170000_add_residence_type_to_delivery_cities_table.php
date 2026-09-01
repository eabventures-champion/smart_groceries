<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('delivery_cities') && !Schema::hasColumn('delivery_cities', 'residence_type')) {
            Schema::table('delivery_cities', function (Blueprint $table) {
                $table->string('residence_type')->default('resident')->after('city');
            });

            // Set off-campus halls as non-resident
            DB::table('delivery_cities')
                ->where('city', 'LIKE', '%off campus%')
                ->orWhere('city', 'LIKE', '%off-campus%')
                ->update(['residence_type' => 'non-resident']);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('delivery_cities') && Schema::hasColumn('delivery_cities', 'residence_type')) {
            Schema::table('delivery_cities', function (Blueprint $table) {
                $table->dropColumn('residence_type');
            });
        }
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('site_settings')) {
            Schema::table('site_settings', function (Blueprint $table) {
                if (!Schema::hasColumn('site_settings', 'admin_2fa_enabled')) {
                    $table->boolean('admin_2fa_enabled')->default(false);
                }
                if (!Schema::hasColumn('site_settings', 'admin_2fa_updated_by')) {
                    $table->string('admin_2fa_updated_by')->nullable();
                }
                if (!Schema::hasColumn('site_settings', 'admin_2fa_updated_at')) {
                    $table->timestamp('admin_2fa_updated_at')->nullable();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('site_settings')) {
            Schema::table('site_settings', function (Blueprint $table) {
                $columns = array_values(array_filter([
                    Schema::hasColumn('site_settings', 'admin_2fa_enabled') ? 'admin_2fa_enabled' : null,
                    Schema::hasColumn('site_settings', 'admin_2fa_updated_by') ? 'admin_2fa_updated_by' : null,
                    Schema::hasColumn('site_settings', 'admin_2fa_updated_at') ? 'admin_2fa_updated_at' : null,
                ]));

                if (!empty($columns)) {
                    $table->dropColumn($columns);
                }
            });
        }
    }
};

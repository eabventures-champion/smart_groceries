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
                if (!Schema::hasColumn('site_settings', 'show_testimonial_summary_pill')) {
                    $table->boolean('show_testimonial_summary_pill')->default(true);
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('site_settings') && Schema::hasColumn('site_settings', 'show_testimonial_summary_pill')) {
            Schema::table('site_settings', function (Blueprint $table) {
                $table->dropColumn('show_testimonial_summary_pill');
            });
        }
    }
};

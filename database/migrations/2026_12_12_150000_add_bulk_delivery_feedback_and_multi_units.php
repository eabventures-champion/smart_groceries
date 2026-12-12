<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('bulk_requests')) {
            Schema::table('bulk_requests', function (Blueprint $table) {
                if (!Schema::hasColumn('bulk_requests', 'delivered_at')) {
                    $table->timestamp('delivered_at')->nullable()->after('paid_at');
                }
                if (!Schema::hasColumn('bulk_requests', 'delivery_rating')) {
                    $table->unsignedTinyInteger('delivery_rating')->nullable()->after('delivered_at');
                }
                if (!Schema::hasColumn('bulk_requests', 'delivery_feedback')) {
                    $table->text('delivery_feedback')->nullable()->after('delivery_rating');
                }
            });
        }

        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                if (!Schema::hasColumn('products', 'bulk_units')) {
                    $table->json('bulk_units')->nullable()->after('bulk_default_unit');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('bulk_requests')) {
            Schema::table('bulk_requests', function (Blueprint $table) {
                if (Schema::hasColumn('bulk_requests', 'delivery_feedback')) {
                    $table->dropColumn('delivery_feedback');
                }
                if (Schema::hasColumn('bulk_requests', 'delivery_rating')) {
                    $table->dropColumn('delivery_rating');
                }
                if (Schema::hasColumn('bulk_requests', 'delivered_at')) {
                    $table->dropColumn('delivered_at');
                }
            });
        }

        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                if (Schema::hasColumn('products', 'bulk_units')) {
                    $table->dropColumn('bulk_units');
                }
            });
        }
    }
};

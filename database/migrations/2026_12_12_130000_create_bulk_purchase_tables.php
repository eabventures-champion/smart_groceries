<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                if (!Schema::hasColumn('products', 'is_bulk_eligible')) {
                    $table->boolean('is_bulk_eligible')->default(false)->index()->after('status');
                }
                if (!Schema::hasColumn('products', 'bulk_default_unit')) {
                    $table->string('bulk_default_unit', 40)->nullable()->after('is_bulk_eligible');
                }
            });
        }

        if (!Schema::hasTable('bulk_requests')) {
            Schema::create('bulk_requests', function (Blueprint $table) {
                $table->id();
                $table->string('quote_no', 32)->unique();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('request_mode', 20)->default('standard');
                $table->string('customer_name');
                $table->string('organisation_name')->nullable();
                $table->string('customer_email')->index();
                $table->string('customer_phone', 40)->index();
                $table->string('bulk_order_type', 80);
                $table->string('estimated_value_tier', 60)->nullable();
                $table->date('preferred_delivery_date');
                $table->string('delivery_location');
                $table->string('delivery_method', 60)->default('SG Delivery');
                $table->text('delivery_instructions')->nullable();
                $table->string('quote_turnaround', 40)->default('Within 24 hours');
                $table->unsignedInteger('expected_attendance')->nullable();
                $table->string('event_budget', 80)->nullable();
                $table->text('event_food_required')->nullable();
                $table->text('event_drinks_required')->nullable();
                $table->text('event_snacks_required')->nullable();
                $table->text('event_other_requirements')->nullable();
                $table->string('status', 40)->default('request_submitted')->index();
                $table->decimal('quoted_subtotal', 12, 2)->nullable();
                $table->decimal('delivery_fee', 10, 2)->default(0);
                $table->decimal('quoted_total', 12, 2)->nullable();
                $table->text('quote_notes_customer')->nullable();
                $table->text('admin_internal_notes')->nullable();
                $table->text('customer_change_request')->nullable();
                $table->string('payment_method', 40)->nullable();
                $table->string('payment_status', 30)->default('unpaid');
                $table->string('payment_reference', 120)->nullable()->index();
                $table->timestamp('quoted_at')->nullable();
                $table->timestamp('accepted_at')->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();

                $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            });
        }

        if (!Schema::hasTable('bulk_request_items')) {
            Schema::create('bulk_request_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('bulk_request_id')->constrained('bulk_requests')->cascadeOnDelete();
                $table->unsignedBigInteger('product_id')->nullable()->index();
                $table->string('product_name');
                $table->string('brand_preference')->nullable();
                $table->unsignedInteger('quantity_needed')->default(1);
                $table->string('unit', 40)->default('Pack');
                $table->string('quantity_range_pref', 80)->default('My requested quantity');
                $table->boolean('allow_alternative')->default(true);
                $table->text('special_instruction')->nullable();
                $table->timestamps();

                $table->foreign('product_id')->references('id')->on('products')->nullOnDelete();
            });
        }

        if (!Schema::hasTable('bulk_quote_options')) {
            Schema::create('bulk_quote_options', function (Blueprint $table) {
                $table->id();
                $table->foreignId('bulk_request_id')->constrained('bulk_requests')->cascadeOnDelete();
                $table->foreignId('bulk_request_item_id')->nullable()->constrained('bulk_request_items')->cascadeOnDelete();
                $table->string('item_label');
                $table->string('option_code', 10)->default('A');
                $table->string('option_title', 120)->nullable();
                $table->unsignedInteger('quantity')->default(1);
                $table->string('unit', 40)->default('Pack');
                $table->decimal('unit_price', 12, 2)->default(0);
                $table->decimal('line_total', 12, 2)->default(0);
                $table->decimal('internal_unit_cost', 12, 2)->nullable();
                $table->boolean('is_selected')->default(false);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('bulk_quote_options');
        Schema::dropIfExists('bulk_request_items');
        Schema::dropIfExists('bulk_requests');

        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                if (Schema::hasColumn('products', 'bulk_default_unit')) {
                    $table->dropColumn('bulk_default_unit');
                }
                if (Schema::hasColumn('products', 'is_bulk_eligible')) {
                    $table->dropColumn('is_bulk_eligible');
                }
            });
        }
    }
};

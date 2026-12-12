<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('bulk_sent_quotations')) {
            Schema::create('bulk_sent_quotations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('bulk_request_id')->constrained('bulk_requests')->cascadeOnDelete();
                $table->string('quote_no', 32)->index();
                $table->unsignedInteger('version')->default(1);
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->unsignedBigInteger('sent_by_admin_id')->nullable()->index();
                $table->string('customer_name');
                $table->string('organisation_name')->nullable();
                $table->string('customer_email')->index();
                $table->string('customer_phone', 40)->index();
                $table->decimal('quoted_subtotal', 12, 2)->default(0);
                $table->decimal('delivery_fee', 10, 2)->default(0);
                $table->decimal('quoted_total', 12, 2)->default(0);
                $table->text('quote_notes_customer')->nullable();
                $table->text('admin_internal_notes')->nullable();
                $table->json('options_snapshot');
                $table->boolean('email_sent')->default(false);
                $table->string('email_error', 255)->nullable();
                $table->timestamp('sent_at')->index();
                $table->timestamps();

                $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
                $table->foreign('sent_by_admin_id')->references('id')->on('users')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('bulk_sent_quotations');
    }
};

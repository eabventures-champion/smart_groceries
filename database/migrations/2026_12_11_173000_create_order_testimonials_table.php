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
        if (!Schema::hasTable('order_testimonials')) {
            Schema::create('order_testimonials', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('order_id')->unique();
                $table->unsignedBigInteger('user_id')->index();
                $table->unsignedTinyInteger('rating')->default(5);
                $table->text('comment');
                $table->string('display_name', 120)->nullable();
                $table->string('campus_label', 180)->nullable();
                $table->string('status', 20)->default('pending')->index();
                $table->timestamp('approved_at')->nullable();
                $table->unsignedBigInteger('approved_by')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_testimonials');
    }
};

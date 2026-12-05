<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->index(['category_id', 'status'], 'products_category_status_idx');
            $table->index(['subcategory_id', 'status'], 'products_subcategory_status_idx');
            $table->index(['brand_id', 'status'], 'products_brand_status_idx');
        });

        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE products ADD INDEX products_status_name_idx (status, product_name(180))');
            DB::statement('ALTER TABLE products ADD FULLTEXT products_search_fulltext (product_name, product_tags, product_code)');
        } else {
            Schema::table('products', function (Blueprint $table) {
                $table->index(['status', 'product_name'], 'products_status_name_idx');
            });
        }
    }

    public function down()
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE products DROP INDEX products_search_fulltext');
        }

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('products_status_name_idx');
            $table->dropIndex('products_category_status_idx');
            $table->dropIndex('products_subcategory_status_idx');
            $table->dropIndex('products_brand_status_idx');
        });
    }
};

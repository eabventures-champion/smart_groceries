<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected function addIndexIfMissing(string $table, array $columns, string $indexName): void
    {
        if (!Schema::hasTable($table)) {
            return;
        }
        foreach ($columns as $col) {
            if (!Schema::hasColumn($table, $col)) {
                return;
            }
        }

        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            $exists = DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$indexName]);
            if (!empty($exists)) {
                return;
            }
        }

        Schema::table($table, function (Blueprint $blueprint) use ($columns, $indexName) {
            $blueprint->index($columns, $indexName);
        });
    }

    protected function dropIndexIfExists(string $table, string $indexName): void
    {
        if (!Schema::hasTable($table)) {
            return;
        }

        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            $exists = DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$indexName]);
            if (empty($exists)) {
                return;
            }
        }

        Schema::table($table, function (Blueprint $blueprint) use ($indexName) {
            $blueprint->dropIndex($indexName);
        });
    }

    public function up()
    {
        $this->addIndexIfMissing('product_attributes', ['product_id', 'status'], 'pa_product_status_idx');
        $this->addIndexIfMissing('orders', ['status'], 'orders_status_idx');
        $this->addIndexIfMissing('orders', ['order_year', 'order_month'], 'orders_year_month_idx');
        $this->addIndexIfMissing('orders', ['order_date'], 'orders_date_idx');
        $this->addIndexIfMissing('orders', ['user_id'], 'orders_user_idx');
        $this->addIndexIfMissing('users', ['role', 'status'], 'users_role_status_idx');
        $this->addIndexIfMissing('users', ['status_identity'], 'users_status_identity_idx');
        $this->addIndexIfMissing('reviews', ['product_id', 'status'], 'reviews_product_status_idx');
        $this->addIndexIfMissing('chat_visitor_logs', ['session_id', 'created_at'], 'chat_logs_session_created_idx');
    }

    public function down()
    {
        $this->dropIndexIfExists('product_attributes', 'pa_product_status_idx');
        $this->dropIndexIfExists('orders', 'orders_status_idx');
        $this->dropIndexIfExists('orders', 'orders_year_month_idx');
        $this->dropIndexIfExists('orders', 'orders_date_idx');
        $this->dropIndexIfExists('orders', 'orders_user_idx');
        $this->dropIndexIfExists('users', 'users_role_status_idx');
        $this->dropIndexIfExists('users', 'users_status_identity_idx');
        $this->dropIndexIfExists('reviews', 'reviews_product_status_idx');
        $this->dropIndexIfExists('chat_visitor_logs', 'chat_logs_session_created_idx');
    }
};

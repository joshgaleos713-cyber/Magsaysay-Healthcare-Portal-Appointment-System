<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('billings', function (Blueprint $table) {
            if (! Schema::hasColumn('billings', 'line_items')) {
                $table->json('line_items')->nullable()->after('description');
            }

            if (! Schema::hasColumn('billings', 'subtotal')) {
                $table->decimal('subtotal', 10, 2)->default(0)->after('line_items');
            }

            if (! Schema::hasColumn('billings', 'discount')) {
                $table->decimal('discount', 10, 2)->default(0)->after('subtotal');
            }

            if (! Schema::hasColumn('billings', 'tax')) {
                $table->decimal('tax', 10, 2)->default(0)->after('discount');
            }

            if (! Schema::hasColumn('billings', 'balance_due')) {
                $table->decimal('balance_due', 10, 2)->default(0)->after('amount');
            }

            if (! Schema::hasColumn('billings', 'service_date')) {
                $table->date('service_date')->nullable()->after('balance_due');
            }

            if (! Schema::hasColumn('billings', 'period_start')) {
                $table->date('period_start')->nullable()->after('service_date');
            }

            if (! Schema::hasColumn('billings', 'period_end')) {
                $table->date('period_end')->nullable()->after('period_start');
            }

            if (! Schema::hasColumn('billings', 'priority')) {
                $table->string('priority')->default('Normal')->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('billings', function (Blueprint $table) {
            foreach (['line_items', 'subtotal', 'discount', 'tax', 'balance_due', 'service_date', 'period_start', 'period_end', 'priority'] as $column) {
                if (Schema::hasColumn('billings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

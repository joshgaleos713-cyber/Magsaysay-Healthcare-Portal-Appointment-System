<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('prescriptions', function (Blueprint $table) {
            if (! Schema::hasColumn('prescriptions', 'quantity')) {
                $table->string('quantity')->nullable()->after('frequency');
            }

            if (! Schema::hasColumn('prescriptions', 'start_date')) {
                $table->date('start_date')->nullable()->after('quantity');
            }

            if (! Schema::hasColumn('prescriptions', 'end_date')) {
                $table->date('end_date')->nullable()->after('start_date');
            }

            if (! Schema::hasColumn('prescriptions', 'pharmacy_notes')) {
                $table->text('pharmacy_notes')->nullable()->after('end_date');
            }

            if (! Schema::hasColumn('prescriptions', 'patient_notes')) {
                $table->text('patient_notes')->nullable()->after('pharmacy_notes');
            }

            if (! Schema::hasColumn('prescriptions', 'last_taken_at')) {
                $table->timestamp('last_taken_at')->nullable()->after('patient_notes');
            }

            if (! Schema::hasColumn('prescriptions', 'taken_count')) {
                $table->unsignedInteger('taken_count')->default(0)->after('last_taken_at');
            }

            if (! Schema::hasColumn('prescriptions', 'refill_requested_at')) {
                $table->timestamp('refill_requested_at')->nullable()->after('taken_count');
            }

            if (! Schema::hasColumn('prescriptions', 'last_refilled_at')) {
                $table->timestamp('last_refilled_at')->nullable()->after('refill_requested_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('prescriptions', function (Blueprint $table) {
            $columns = [
                'quantity',
                'start_date',
                'end_date',
                'pharmacy_notes',
                'patient_notes',
                'last_taken_at',
                'taken_count',
                'refill_requested_at',
                'last_refilled_at',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('prescriptions', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('records', function (Blueprint $table) {
            if (! Schema::hasColumn('records', 'description')) {
                $table->text('description')->nullable()->after('type');
            }

            if (! Schema::hasColumn('records', 'facility')) {
                $table->string('facility')->nullable()->after('doctor');
            }

            if (! Schema::hasColumn('records', 'priority')) {
                $table->string('priority')->default('Normal')->after('status');
            }

            if (! Schema::hasColumn('records', 'reviewed_at')) {
                $table->timestamp('reviewed_at')->nullable()->after('admin_note');
            }

            if (! Schema::hasColumn('records', 'reviewed_by')) {
                $table->foreignId('reviewed_by')->nullable()->after('reviewed_at')->constrained('users')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('records', function (Blueprint $table) {
            if (Schema::hasColumn('records', 'reviewed_by')) {
                $table->dropConstrainedForeignId('reviewed_by');
            }

            foreach (['description', 'facility', 'priority', 'reviewed_at'] as $column) {
                if (Schema::hasColumn('records', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

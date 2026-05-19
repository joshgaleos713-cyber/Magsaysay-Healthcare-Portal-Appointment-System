<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'blood_type')) {
                $table->string('blood_type', 10)->nullable()->after('phone');
            }
            if (! Schema::hasColumn('users', 'allergies')) {
                $table->text('allergies')->nullable()->after('blood_type');
            }
            if (! Schema::hasColumn('users', 'emergency_contact_name')) {
                $table->string('emergency_contact_name')->nullable()->after('allergies');
            }
            if (! Schema::hasColumn('users', 'emergency_contact_phone')) {
                $table->string('emergency_contact_phone', 40)->nullable()->after('emergency_contact_name');
            }
            if (! Schema::hasColumn('users', 'current_medications')) {
                $table->text('current_medications')->nullable()->after('emergency_contact_phone');
            }
            if (! Schema::hasColumn('users', 'medical_history')) {
                $table->text('medical_history')->nullable()->after('current_medications');
            }
            if (! Schema::hasColumn('users', 'chronic_conditions')) {
                $table->text('chronic_conditions')->nullable()->after('medical_history');
            }
        });

        foreach (['appointments', 'records', 'prescriptions'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (! Schema::hasColumn($tableName, 'assigned_staff_id')) {
                    $table->foreignId('assigned_staff_id')->nullable()->after('user_id')->constrained('users')->nullOnDelete();
                }
            });
        }
    }

    public function down(): void
    {
        foreach (['prescriptions', 'records', 'appointments'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (Schema::hasColumn($tableName, 'assigned_staff_id')) {
                    $table->dropConstrainedForeignId('assigned_staff_id');
                }
            });
        }

        Schema::table('users', function (Blueprint $table) {
            foreach ([
                'chronic_conditions',
                'medical_history',
                'current_medications',
                'emergency_contact_phone',
                'emergency_contact_name',
                'allergies',
                'blood_type',
            ] as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

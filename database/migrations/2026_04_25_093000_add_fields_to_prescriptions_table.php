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
        Schema::table('prescriptions', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->after('id');
            $table->string('name')->nullable()->after('user_id');
            $table->string('email')->nullable()->after('name');
            $table->text('medications')->nullable()->after('email');
            $table->string('status')->default('Active')->after('medications');
            $table->string('refill_status')->default('None')->after('status');
            $table->integer('refill_count')->default(0)->after('refill_status');
            $table->boolean('refill_available')->default(false)->after('refill_count');
            $table->text('instructions')->nullable()->after('refill_available');
            $table->string('doctor')->nullable()->after('instructions');
            $table->string('dosage')->nullable()->after('doctor');
            $table->string('frequency')->nullable()->after('dosage');

            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prescriptions', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn([
                'user_id', 'name', 'email', 'medications', 'status', 'refill_status', 'refill_count', 'refill_available', 'instructions', 'doctor', 'dosage', 'frequency',
            ]);
        });
    }
};

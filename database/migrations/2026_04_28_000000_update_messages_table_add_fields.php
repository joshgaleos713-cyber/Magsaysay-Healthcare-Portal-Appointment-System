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
        Schema::table('messages', function (Blueprint $table) {
            if (! Schema::hasColumn('messages', 'sender_id')) {
                $table->unsignedBigInteger('sender_id')->after('id');
            }
            if (! Schema::hasColumn('messages', 'receiver_id')) {
                $table->unsignedBigInteger('receiver_id')->after('sender_id');
            }
            if (! Schema::hasColumn('messages', 'body')) {
                $table->text('body')->after('receiver_id');
            }
            if (! Schema::hasColumn('messages', 'read_at')) {
                $table->timestamp('read_at')->nullable()->after('body');
            }

            // Note: foreign key constraints omitted to avoid duplicate constraint issues
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            try {
                $table->dropForeign(['sender_id']);
            } catch (Exception $e) {
            }
            try {
                $table->dropForeign(['receiver_id']);
            } catch (Exception $e) {
            }

            if (Schema::hasColumn('messages', 'read_at')) {
                $table->dropColumn('read_at');
            }
            if (Schema::hasColumn('messages', 'body')) {
                $table->dropColumn('body');
            }
            if (Schema::hasColumn('messages', 'receiver_id')) {
                $table->dropColumn('receiver_id');
            }
            if (Schema::hasColumn('messages', 'sender_id')) {
                $table->dropColumn('sender_id');
            }
        });
    }
};

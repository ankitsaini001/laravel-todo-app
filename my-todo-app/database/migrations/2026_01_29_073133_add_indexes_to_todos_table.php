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
        Schema::table('todos', function (Blueprint $table) {
            // Add indexes for faster queries
            $table->index('user_id');
            $table->index('is_completed');
            $table->index('priority');
            $table->index('due_date');
            $table->index('created_at');
            
            // Add fulltext index for fast text search (MySQL 5.6+)
            $table->fullText(['title', 'description']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('todos', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['is_completed']);
            $table->dropIndex(['priority']);
            $table->dropIndex(['due_date']);
            $table->dropIndex(['created_at']);
            $table->dropFullText(['title', 'description']);
        });
    }
};

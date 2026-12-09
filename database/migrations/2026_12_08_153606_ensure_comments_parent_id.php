<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('comments', 'parent_id')) {
            return;
        }

        Schema::table('comments', function (Blueprint $table) {
            // A reply points at its top-level comment. Deleting the comment deletes its replies.
            $table->foreignId('parent_id')->nullable()->after('post_id')
                ->constrained('comments')->cascadeOnDelete();

            $table->index(['post_id', 'parent_id', 'is_approved'], 'comments_thread_index');
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('comments', 'parent_id')) {
            return;
        }

        Schema::table('comments', function (Blueprint $table) {
            $table->dropForeign(['parent_id']);
            $table->dropIndex('comments_thread_index');
            $table->dropColumn('parent_id');
        });
    }
};

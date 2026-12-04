<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('post_view_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();
            $table->string('source', 20);                    // direct | search | social | email | other | internal
            $table->string('referrer_host', 120)->nullable(); // e.g. google.com
            $table->timestamp('viewed_at')->useCurrent();

            $table->index(['post_id', 'viewed_at']);
            $table->index('viewed_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('post_view_logs');
    }
};

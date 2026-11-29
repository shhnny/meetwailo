<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('waiting_item_id')->constrained()->cascadeOnDelete();
            $table->enum('old_status', ['pending', 'processing', 'completed', 'delayed', 'cancelled'])->nullable();
            $table->enum('new_status', ['pending', 'processing', 'completed', 'delayed', 'cancelled']);
            $table->text('notes')->nullable();
            $table->timestamp('changed_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('status_histories');
    }
};

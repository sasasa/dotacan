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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('target_id')->constrained()->cascadeOnDelete();
            $table->dateTime('cancelled_on');
            $table->smallInteger('notice_hours')->nullable();
            $table->text('detail');
            $table->boolean('is_anonymous')->default(false);
            $table->tinyInteger('status')->default(0);
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();

            $table->index(['target_id', 'status', 'archived_at']);
            $table->index(['user_id', 'target_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('household_visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('household_id')->constrained('households')->cascadeOnDelete();

            $table->dateTime('visited_at')->index();
            $table->string('title')->nullable(); // เช่น "เยี่ยมบ้าน"
            $table->text('note')->nullable();
            $table->unsignedBigInteger('by_user_id')->nullable();

            $table->timestamps();

            $table->index(['household_id', 'visited_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('household_visits');
    }
};

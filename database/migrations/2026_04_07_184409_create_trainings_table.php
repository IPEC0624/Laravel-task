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
    Schema::create('trainings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('name');
        $table->text('description')->nullable();
        $table->integer('weight');
        $table->integer('reps');
        $table->integer('sets');
        $table->integer('pr')->nullable(); // ここが重要！
        $table->string('type'); // compound or isolation
        $table->string('image_path')->nullable();
        $table->boolean('is_public')->default(false);
        $table->timestamp('last_edited_at')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trainings');
    }
};

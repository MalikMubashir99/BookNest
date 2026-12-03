<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('club_discussions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clubs_id')->constrained('club')->cascadeOnDelete();;
            $table->foreignId('book_id')->constrained('books')->cascadeOnDelete();;
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();;
            $table->foreignId('parent_id')->constrained('club_discussions')->cascadeOnDelete();;
            $table->text('body');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('club_discussions');
    }
};

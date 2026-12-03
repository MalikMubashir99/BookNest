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
        Schema::create('club_books', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clubs_id')->constrained('clubs')->cascadeOnDelete();
            $table->foreignId('book_id')->constrained('books')->cascadeOnDelete();
            $table->string('month');
            $table->string('status')->enum('upcoming','reading','finished')->default('upcoming');
            $table->timestamps();
            $table->unique(['clubs_id','book_id','month']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('club_books');
    }
};

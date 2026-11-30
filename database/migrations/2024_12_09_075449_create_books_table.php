<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();
            $table->string('author');
            $table->string('isbn', 13)->unique();
            $table->string('publisher');
            $table->date('publication_date');
            $table->unsignedInteger('pages');
            $table->unsignedInteger('weight_grams');
            $table->decimal('width_cm', 5, 1);
            $table->decimal('length_cm', 5, 1);
            $table->unsignedInteger('price');
            $table->unsignedInteger('stock')->default(0);
            $table->string('image');
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->foreignId('format_id')->constrained()->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};

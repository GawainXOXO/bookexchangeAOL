<?php

namespace Tests\Feature;

use App\Models\Book;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_list_and_show_books(): void
    {
        $book = Book::factory()->create();

        $this->getJson('/api/books')->assertOk()->assertJsonPath('data.0.title', $book->title);
        $this->getJson("/api/books/{$book->id}")->assertOk()->assertJsonPath('category.id', $book->category_id);
    }

    public function test_store_requires_valid_data(): void
    {
        $this->postJson('/api/books', [])->assertUnprocessable()->assertJsonValidationErrors(['title', 'isbn', 'image']);
    }

    public function test_delete_book(): void
    {
        $book = Book::factory()->create();

        $this->deleteJson("/api/books/{$book->id}")->assertNoContent();
        $this->assertModelMissing($book);
    }
}

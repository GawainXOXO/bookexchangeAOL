<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Format;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminBookTest extends TestCase
{
    use RefreshDatabase;

    private function bookData(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Laut Bercerita',
            'author' => 'Leila S. Chudori',
            'isbn' => '9786024246945',
            'publisher' => 'KPG',
            'publication_date' => '2017-10-01',
            'pages' => 394,
            'weight_grams' => 400,
            'width_cm' => 13.5,
            'length_cm' => 20,
            'price' => 99000,
            'stock' => 10,
            'category_id' => Category::factory()->create()->id,
            'format_id' => Format::factory()->create()->id,
        ], $overrides);
    }

    public function test_admin_pages_render(): void
    {
        $this->seed();

        $this->get(route('admin.books.index'))->assertOk();
        $this->get(route('admin.books.create'))->assertOk();
        $this->get(route('admin.books.edit', Book::first()))->assertOk();
        $this->get(route('admin.categories.index'))->assertOk();
        $this->get(route('admin.readers.index'))->assertOk();
    }

    public function test_store_book_with_cover(): void
    {
        Storage::fake('public');

        $this->post(route('admin.books.store'), $this->bookData([
            'image' => UploadedFile::fake()->image('cover.jpg'),
        ]))->assertRedirect(route('admin.books.index'));

        $book = Book::firstWhere('isbn', '9786024246945');
        $this->assertNotNull($book);
        Storage::disk('public')->assertExists($book->image);
    }

    public function test_store_validates_input(): void
    {
        $this->post(route('admin.books.store'), $this->bookData(['isbn' => '123', 'title' => '']))
            ->assertSessionHasErrors(['isbn', 'title', 'image']);

        $this->assertDatabaseCount('books', 0);
    }

    public function test_update_without_new_cover_keeps_old_image(): void
    {
        $book = Book::factory()->create();

        $this->put(route('admin.books.update', $book), $this->bookData(['title' => 'Judul Baru']))
            ->assertRedirect(route('admin.books.index'));

        $book->refresh();
        $this->assertSame('Judul Baru', $book->title);
        $this->assertSame('images/kpop.jpeg', $book->image);
    }

    public function test_destroy_book(): void
    {
        $book = Book::factory()->create();

        $this->delete(route('admin.books.destroy', $book))->assertRedirect(route('admin.books.index'));

        $this->assertModelMissing($book);
    }

    public function test_category_in_use_cannot_be_deleted(): void
    {
        $book = Book::factory()->create();

        $this->delete(route('admin.categories.destroy', $book->category))->assertSessionHas('error');

        $this->assertModelExists($book->category);
    }
}

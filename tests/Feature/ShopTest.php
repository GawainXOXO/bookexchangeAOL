<?php

namespace Tests\Feature;

use App\Models\Book;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopTest extends TestCase
{
    use RefreshDatabase;

    private function checkoutData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'address' => 'Jl. Merdeka No. 10, Jakarta',
            'shipping' => 'Reguler',
            'payment_method' => 'E-Wallet',
            'quantity' => 2,
        ], $overrides);
    }

    public function test_seeded_catalog_pages_render(): void
    {
        $this->seed();
        $book = Book::first();

        $this->get('/')->assertOk()->assertSee($book->title);
        $this->get(route('shop.show', $book))->assertOk()->assertSee($book->isbn);
        $this->get(route('shop.checkout', $book))->assertOk();
    }

    public function test_search_filters_books(): void
    {
        Book::factory()->create(['title' => 'Laskar Pelangi']);
        Book::factory()->create(['title' => 'Bumi Manusia']);

        $this->get('/?q=pelangi')->assertSee('Laskar Pelangi')->assertDontSee('Bumi Manusia');
    }

    public function test_purchase_records_reader_and_decrements_stock(): void
    {
        $book = Book::factory()->create(['stock' => 5]);

        $this->post(route('shop.purchase', $book), $this->checkoutData())
            ->assertRedirect(route('shop.show', $book));

        $this->assertSame(3, $book->fresh()->stock);
        $this->assertDatabaseHas('readers', ['email' => 'budi@example.com']);
        $this->assertDatabaseHas('book_reader', ['book_id' => $book->id, 'quantity' => 2]);
    }

    public function test_cannot_buy_more_than_stock(): void
    {
        $book = Book::factory()->create(['stock' => 1]);

        $this->post(route('shop.purchase', $book), $this->checkoutData(['quantity' => 3]))
            ->assertSessionHasErrors('quantity');

        $this->assertSame(1, $book->fresh()->stock);
    }

    public function test_sold_out_book_redirects_away_from_checkout(): void
    {
        $book = Book::factory()->create(['stock' => 0]);

        $this->get(route('shop.checkout', $book))->assertRedirect(route('shop.show', $book));
    }
}

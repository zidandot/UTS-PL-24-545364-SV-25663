<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BookFavoriteTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        Sanctum::actingAs($this->user);
    }

    public function test_user_cannot_have_more_than_three_favorite_books(): void
    {
        $books = Book::factory()->count(4)->create();

        foreach ($books->take(3) as $book) {
            $this->postJson("/api/books/{$book->id}/favorite")->assertCreated();
        }

        $this->postJson("/api/books/{$books[3]->id}/favorite")
            ->assertUnprocessable()
            ->assertJsonPath('message', 'Batas maksimal 3 buku favorit telah tercapai.');

        $this->assertDatabaseCount('book_favorites', 3);
        $this->assertDatabaseMissing('book_favorites', [
            'user_id' => $this->user->id,
            'book_id' => $books[3]->id,
        ]);
    }

    public function test_favoriting_the_same_book_twice_returns_conflict(): void
    {
        $book = Book::factory()->create();

        $this->postJson("/api/books/{$book->id}/favorite")->assertCreated();
        $this->postJson("/api/books/{$book->id}/favorite")
            ->assertConflict()
            ->assertJsonPath('message', 'Buku sudah ada di daftar favorit.');

        $this->assertDatabaseCount('book_favorites', 1);
    }

    public function test_book_list_marks_favorites_for_the_current_user_only(): void
    {
        $book = Book::factory()->create();

        $this->postJson("/api/books/{$book->id}/favorite")->assertCreated();
        $this->getJson('/api/books')
            ->assertOk()
            ->assertJsonPath('data.0.is_favorite', true);

        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/books')
            ->assertOk()
            ->assertJsonPath('data.0.is_favorite', false);
    }

    public function test_user_can_remove_a_favorite_without_changing_the_book(): void
    {
        $book = Book::factory()->borrowed()->create();

        $this->postJson("/api/books/{$book->id}/favorite")->assertCreated();
        $this->deleteJson("/api/books/{$book->id}/favorite")
            ->assertOk()
            ->assertJsonPath('data.is_favorite', false);

        $this->assertDatabaseMissing('book_favorites', [
            'user_id' => $this->user->id,
            'book_id' => $book->id,
        ]);
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'status' => Book::STATUS_BORROWED,
        ]);
    }

    public function test_favorite_endpoints_require_authentication(): void
    {
        $book = Book::factory()->create();
        $this->app['auth']->forgetGuards();

        $this->postJson("/api/books/{$book->id}/favorite")->assertUnauthorized();
        $this->deleteJson("/api/books/{$book->id}/favorite")->assertUnauthorized();
    }
}

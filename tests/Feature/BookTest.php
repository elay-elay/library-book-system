<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookTest extends TestCase
{
    use RefreshDatabase;

    public function test_book_can_be_created_with_valid_data(): void
    {
        $user = User::factory()->create(['role' => 'librarian']);

        $response = $this->actingAs($user)->post('/books', [
            'title' => 'The Great Gatsby',
            'author' => 'F. Scott Fitzgerald',
            'isbn' => '978-0-7432-7356-5',
            'quantity' => 5,
        ]);

        $response->assertRedirect(route('books.index'));
        $this->assertDatabaseHas('books', [
            'title' => 'The Great Gatsby',
            'author' => 'F. Scott Fitzgerald',
            'isbn' => '978-0-7432-7356-5',
            'quantity' => 5,
        ]);
    }

    public function test_book_creation_rejects_invalid_author_with_numbers(): void
    {
        $user = User::factory()->create(['role' => 'librarian']);

        $response = $this->actingAs($user)->post('/books', [
            'title' => 'Test Book',
            'author' => 'John123',
            'isbn' => '978-0-7432-7356-5',
            'quantity' => 1,
        ]);

        $response->assertSessionHasErrors('author');
        $this->assertDatabaseMissing('books', ['title' => 'Test Book']);
    }

    public function test_book_creation_rejects_invalid_author_with_special_characters(): void
    {
        $user = User::factory()->create(['role' => 'librarian']);

        $response = $this->actingAs($user)->post('/books', [
            'title' => 'Test Book',
            'author' => 'John@Doe',
            'isbn' => '978-0-7432-7356-5',
            'quantity' => 1,
        ]);

        $response->assertSessionHasErrors('author');
    }

    public function test_book_creation_rejects_empty_author(): void
    {
        $user = User::factory()->create(['role' => 'librarian']);

        $response = $this->actingAs($user)->post('/books', [
            'title' => 'Test Book',
            'author' => '',
            'isbn' => '978-0-7432-7356-5',
            'quantity' => 1,
        ]);

        $response->assertSessionHasErrors('author');
    }

    public function test_book_creation_rejects_whitespace_only_author(): void
    {
        $user = User::factory()->create(['role' => 'librarian']);

        $response = $this->actingAs($user)->post('/books', [
            'title' => 'Test Book',
            'author' => '   ',
            'isbn' => '978-0-7432-7356-5',
            'quantity' => 1,
        ]);

        $response->assertSessionHasErrors('author');
    }

    public function test_book_creation_normalizes_author_spaces(): void
    {
        $user = User::factory()->create(['role' => 'librarian']);

        $response = $this->actingAs($user)->post('/books', [
            'title' => 'Test Book',
            'author' => '  F.   Scott   Fitzgerald  ',
            'isbn' => '978-0-7432-7356-5',
            'quantity' => 1,
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('books', ['author' => 'F. Scott Fitzgerald']);
    }

    public function test_book_creation_accepts_valid_hyphenated_and_apostrophe_names(): void
    {
        $user = User::factory()->create(['role' => 'librarian']);

        $response = $this->actingAs($user)->post('/books', [
            'title' => 'Test Book',
            'author' => "Anne-Marie O'Connor",
            'isbn' => '978-0-7432-7356-5',
            'quantity' => 1,
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('books', ['author' => "Anne-Marie O'Connor"]);
    }

    public function test_book_creation_rejects_invalid_isbn(): void
    {
        $user = User::factory()->create(['role' => 'librarian']);

        $response = $this->actingAs($user)->post('/books', [
            'title' => 'Test Book',
            'author' => 'Valid Author',
            'isbn' => 'INVALID-ISBN',
            'quantity' => 1,
        ]);

        $response->assertSessionHasErrors('isbn');
    }

    public function test_book_can_be_updated_with_valid_data(): void
    {
        $user = User::factory()->create(['role' => 'librarian']);
        $book = Book::factory()->create(['quantity' => 5, 'available_quantity' => 5]);

        $response = $this->actingAs($user)->put("/books/{$book->id}", [
            'title' => 'Updated Title',
            'author' => 'Updated Author',
            'isbn' => '978-0-7432-7356-5',
            'quantity' => 10,
        ]);

        $response->assertRedirect(route('books.index'));
        $this->assertDatabaseHas('books', ['title' => 'Updated Title', 'author' => 'Updated Author']);
    }
}

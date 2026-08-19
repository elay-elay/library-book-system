<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BorrowReturnTest extends TestCase
{
    use RefreshDatabase;

    public function test_borrow_can_be_recorded_with_valid_data(): void
    {
        $user = User::factory()->create(['role' => 'librarian']);
        $book = Book::factory()->create(['available_quantity' => 5]);

        $response = $this->actingAs($user)->post('/borrow-return/borrow', [
            'student_name' => 'Juan Dela Cruz',
            'student_number' => '2024-001',
            'course' => 'BS Computer Science',
            'year_section' => '3-1',
            'book_id' => $book->id,
            'due_date' => now()->addDays(7)->format('Y-m-d'),
            'remarks' => '',
        ]);

        $response->assertRedirect(route('borrow-return.index'));
        $this->assertDatabaseHas('students', ['name' => 'Juan Dela Cruz']);
    }

    public function test_borrow_rejects_invalid_student_name_with_numbers(): void
    {
        $user = User::factory()->create(['role' => 'librarian']);
        $book = Book::factory()->create(['available_quantity' => 5]);

        $response = $this->actingAs($user)->post('/borrow-return/borrow', [
            'student_name' => 'John123',
            'student_number' => '2024-001',
            'book_id' => $book->id,
        ]);

        $response->assertSessionHasErrors('student_name');
    }

    public function test_borrow_rejects_invalid_student_name_with_special_characters(): void
    {
        $user = User::factory()->create(['role' => 'librarian']);
        $book = Book::factory()->create(['available_quantity' => 5]);

        $response = $this->actingAs($user)->post('/borrow-return/borrow', [
            'student_name' => 'John@Doe',
            'student_number' => '2024-001',
            'book_id' => $book->id,
        ]);

        $response->assertSessionHasErrors('student_name');
    }

    public function test_borrow_rejects_empty_student_name(): void
    {
        $user = User::factory()->create(['role' => 'librarian']);
        $book = Book::factory()->create(['available_quantity' => 5]);

        $response = $this->actingAs($user)->post('/borrow-return/borrow', [
            'student_name' => '',
            'student_number' => '2024-001',
            'book_id' => $book->id,
        ]);

        $response->assertSessionHasErrors('student_name');
    }

    public function test_borrow_rejects_whitespace_only_student_name(): void
    {
        $user = User::factory()->create(['role' => 'librarian']);
        $book = Book::factory()->create(['available_quantity' => 5]);

        $response = $this->actingAs($user)->post('/borrow-return/borrow', [
            'student_name' => '   ',
            'student_number' => '2024-001',
            'book_id' => $book->id,
        ]);

        $response->assertSessionHasErrors('student_name');
    }

    public function test_borrow_normalizes_student_name_spaces(): void
    {
        $user = User::factory()->create(['role' => 'librarian']);
        $book = Book::factory()->create(['available_quantity' => 5]);

        $response = $this->actingAs($user)->post('/borrow-return/borrow', [
            'student_name' => '  Juan   Dela   Cruz  ',
            'student_number' => '2024-002',
            'book_id' => $book->id,
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('students', ['name' => 'Juan Dela Cruz']);
    }

    public function test_borrow_accepts_valid_hyphenated_and_apostrophe_names(): void
    {
        $user = User::factory()->create(['role' => 'librarian']);
        $book = Book::factory()->create(['available_quantity' => 5]);

        $response = $this->actingAs($user)->post('/borrow-return/borrow', [
            'student_name' => "Anne-Marie O'Connor",
            'student_number' => '2024-003',
            'book_id' => $book->id,
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('students', ['name' => "Anne-Marie O'Connor"]);
    }
}

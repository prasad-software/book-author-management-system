<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Book;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test listing all books.
     */
    public function test_can_list_all_books(): void
    {
        $author = Author::factory()->create();
        Book::factory()->count(3)->create(['author_id' => $author->id]);

        $response = $this->getJson('/api/books');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    '*' => ['id', 'title', 'author_id', 'published_year', 'created_at', 'updated_at', 'author']
                ]
            ]);
    }

    /**
     * Test creating a new book.
     */
    public function test_can_create_book(): void
    {
        $author = Author::factory()->create();

        $bookData = [
            'title' => 'Test Book Title',
            'author_id' => $author->id,
            'published_year' => 2024,
        ];

        $response = $this->postJson('/api/books', $bookData);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'Book created successfully',
            ])
            ->assertJsonFragment(['title' => 'Test Book Title']);

        $this->assertDatabaseHas('books', ['title' => 'Test Book Title']);
    }

    /**
     * Test showing a single book.
     */
    public function test_can_show_single_book(): void
    {
        $author = Author::factory()->create();
        $book = Book::factory()->create(['author_id' => $author->id]);

        $response = $this->getJson("/api/books/{$book->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'id' => $book->id,
                    'title' => $book->title,
                    'author_id' => $book->author_id,
                ]
            ]);
    }

    /**
     * Test updating a book.
     */
    public function test_can_update_book(): void
    {
        $author = Author::factory()->create();
        $book = Book::factory()->create(['author_id' => $author->id]);

        $updateData = [
            'title' => 'Updated Book Title',
            'published_year' => 2023,
        ];

        $response = $this->putJson("/api/books/{$book->id}", $updateData);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Book updated successfully',
            ])
            ->assertJsonFragment(['title' => 'Updated Book Title']);

        $this->assertDatabaseHas('books', ['title' => 'Updated Book Title']);
    }

    /**
     * Test deleting a book.
     */
    public function test_can_delete_book(): void
    {
        $author = Author::factory()->create();
        $book = Book::factory()->create(['author_id' => $author->id]);

        $response = $this->deleteJson("/api/books/{$book->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Book deleted successfully',
            ]);

        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    /**
     * Test validation error when creating book with invalid data.
     */
    public function test_cannot_create_book_with_invalid_data(): void
    {
        $response = $this->postJson('/api/books', [
            'title' => '',
            'author_id' => 999,
            'published_year' => 500,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title', 'author_id', 'published_year']);
    }

    /**
     * Test that deleting an author also deletes their books (cascade).
     */
    public function test_deleting_author_cascades_to_books(): void
    {
        $author = Author::factory()->create();
        $book = Book::factory()->create(['author_id' => $author->id]);

        $this->deleteJson("/api/authors/{$author->id}");

        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }
}

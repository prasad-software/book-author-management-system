<?php

namespace Tests\Feature;

use App\Models\Author;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test listing all authors.
     */
    public function test_can_list_all_authors(): void
    {
        Author::factory()->count(3)->create();

        $response = $this->getJson('/api/authors');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    '*' => ['id', 'name', 'email', 'bio', 'created_at', 'updated_at']
                ]
            ]);
    }

    /**
     * Test creating a new author.
     */
    public function test_can_create_author(): void
    {
        $authorData = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'bio' => 'A test author biography',
        ];

        $response = $this->postJson('/api/authors', $authorData);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'Author created successfully',
            ])
            ->assertJsonFragment(['name' => 'John Doe']);

        $this->assertDatabaseHas('authors', ['email' => 'john@example.com']);
    }

    /**
     * Test showing a single author.
     */
    public function test_can_show_single_author(): void
    {
        $author = Author::factory()->create();

        $response = $this->getJson("/api/authors/{$author->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'id' => $author->id,
                    'name' => $author->name,
                    'email' => $author->email,
                ]
            ]);
    }

    /**
     * Test updating an author.
     */
    public function test_can_update_author(): void
    {
        $author = Author::factory()->create();

        $updateData = [
            'name' => 'Updated Name',
            'bio' => 'Updated biography',
        ];

        $response = $this->putJson("/api/authors/{$author->id}", $updateData);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Author updated successfully',
            ])
            ->assertJsonFragment(['name' => 'Updated Name']);

        $this->assertDatabaseHas('authors', ['name' => 'Updated Name']);
    }

    /**
     * Test deleting an author.
     */
    public function test_can_delete_author(): void
    {
        $author = Author::factory()->create();

        $response = $this->deleteJson("/api/authors/{$author->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Author deleted successfully',
            ]);

        $this->assertDatabaseMissing('authors', ['id' => $author->id]);
    }

    /**
     * Test validation error when creating author with invalid data.
     */
    public function test_cannot_create_author_with_invalid_data(): void
    {
        $response = $this->postJson('/api/authors', [
            'name' => '',
            'email' => 'invalid-email',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email']);
    }
}

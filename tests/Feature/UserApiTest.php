<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UserApiTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_can_list_users(): void
    {
        User::factory()->count(5)->create();

        $response = $this->getJson('/api/users');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'data' => [
                         '*' => [
                             'id',
                             'name',
                             'email',
                             'telephone',
                             'email_verified_at',
                             'created_at',
                             'updated_at'
                         ]
                     ],
                     'links',
                     'meta'
                 ]);
    }

    public function test_can_create_user(): void
    {
        $userData = [
            'name' => $this->faker->name,
            'email' => $this->faker->unique()->safeEmail,
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'telephone' => $this->faker->phoneNumber,
        ];

        $response = $this->postJson('/api/users', $userData);

        $response->assertStatus(201)
                 ->assertJsonStructure([
                     'message',
                     'data' => [
                         'id',
                         'name',
                         'email',
                         'telephone',
                         'email_verified_at',
                         'created_at',
                         'updated_at'
                     ]
                 ]);

        $this->assertDatabaseHas('users', [
            'name' => $userData['name'],
            'email' => $userData['email'],
            'telephone' => $userData['telephone'],
        ]);
    }

    public function test_can_show_user(): void
    {
        $user = User::factory()->create();

        $response = $this->getJson("/api/users/{$user->id}");

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'message',
                     'data' => [
                         'id',
                         'name',
                         'email',
                         'telephone',
                         'email_verified_at',
                         'created_at',
                         'updated_at'
                     ]
                 ]);
    }

    public function test_can_update_user(): void
    {
        $user = User::factory()->create();
        $updateData = [
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
        ];

        $response = $this->putJson("/api/users/{$user->id}", $updateData);

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'message',
                     'data' => [
                         'id',
                         'name',
                         'email',
                         'telephone',
                         'email_verified_at',
                         'created_at',
                         'updated_at'
                     ]
                 ]);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
        ]);
    }

    public function test_can_delete_user(): void
    {
        $user = User::factory()->create();

        $response = $this->deleteJson("/api/users/{$user->id}");

        $response->assertStatus(200)
                 ->assertJson(['message' => 'Utilisateur supprimé avec succès.']);

        $this->assertSoftDeleted('users', ['id' => $user->id]);
    }

    public function test_validation_fails_on_create_user(): void
    {
        $response = $this->postJson('/api/users', []);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['name', 'email', 'password']);
    }

    public function test_can_search_users(): void
    {
        User::factory()->create(['name' => 'John Doe']);
        User::factory()->create(['name' => 'Jane Smith']);

        $response = $this->getJson('/api/users?search=John');

        $response->assertStatus(200);
        $response->assertJsonFragment(['name' => 'John Doe']);
        $response->assertJsonMissing(['name' => 'Jane Smith']);
    }

    public function test_user_not_found(): void
    {
        $response = $this->getJson('/api/users/999');

        $response->assertStatus(404)
                 ->assertJson(['message' => 'Ressource non trouvée.']);
    }

    public function test_invalid_sort_field(): void
    {
        User::factory()->count(5)->create();

        $response = $this->getJson('/api/users?sort_by=invalid_field');

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['sort_by']);
    }

    public function test_restore_non_deleted_user(): void
    {
        $user = User::factory()->create();

        $response = $this->postJson("/api/users/{$user->id}/restore");

        $response->assertStatus(400)
                 ->assertJson(['message' => 'Cet utilisateur n\'est pas supprimé.']);
    }

    public function test_force_delete_non_deleted_user(): void
    {
        $user = User::factory()->create();

        $response = $this->deleteJson("/api/users/{$user->id}/force-delete");

        $response->assertStatus(400)
                 ->assertJson(['message' => 'Veuillez d\'abord supprimer cet utilisateur avant de le supprimer définitivement.']);
    }
}

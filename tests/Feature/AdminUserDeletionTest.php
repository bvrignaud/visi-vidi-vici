<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminUserDeletionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_delete_a_user_and_their_photo_and_tokens(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('profile-photos/avatar.jpg', 'photo');
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create(['profile_photo_path' => 'profile-photos/avatar.jpg']);
        $token = $user->createToken('test')->accessToken;

        $this->actingAs($admin)->delete('/admin/users/'.$user->id)->assertRedirect('/admin/users');

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $this->assertDatabaseMissing('personal_access_tokens', ['id' => $token->id]);
        Storage::disk('public')->assertMissing('profile-photos/avatar.jpg');
    }

    public function test_guest_and_non_admin_cannot_delete_users(): void
    {
        $user = User::factory()->create();
        $this->delete('/admin/users/'.$user->id)->assertRedirect('/login');
        $this->actingAs(User::factory()->create(['is_admin' => false]))->delete('/admin/users/'.$user->id)->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }

    public function test_unverified_admin_cannot_delete_users(): void
    {
        $user = User::factory()->create();
        $admin = User::factory()->unverified()->create(['is_admin' => true]);
        $this->actingAs($admin)->delete('/admin/users/'.$user->id)->assertRedirect('/email/verify');
        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }

    public function test_admin_cannot_delete_their_own_account_from_admin_page(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->delete('/admin/users/'.$admin->id)->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_deleting_a_missing_user_returns_not_found(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->delete('/admin/users/00000000-0000-0000-0000-000000000000')->assertNotFound();
    }
}

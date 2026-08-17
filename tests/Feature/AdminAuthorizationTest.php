<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('http://admin.localhost/dashboard')->assertRedirect('http://admin.localhost/login');
    }

    public function test_staff_cannot_manage_packages(): void
    {
        $staff = User::factory()->create(['role' => User::ROLE_STAFF]);

        $this->actingAs($staff)
            ->get('http://admin.localhost/packages')
            ->assertForbidden();
    }

    public function test_owner_can_manage_packages(): void
    {
        $owner = User::factory()->create(['role' => User::ROLE_OWNER]);

        $this->actingAs($owner)
            ->get('http://admin.localhost/packages')
            ->assertOk();
    }

    public function test_inactive_user_is_logged_out(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_OWNER, 'is_active' => false]);

        $this->actingAs($user)
            ->get('http://admin.localhost/dashboard')
            ->assertForbidden();
    }

    public function test_staff_cannot_manage_users(): void
    {
        $staff = User::factory()->create(['role' => User::ROLE_STAFF]);

        $this->actingAs($staff)
            ->get('http://admin.localhost/users')
            ->assertForbidden();
    }

    public function test_admin_cannot_manage_users(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->get('http://admin.localhost/users')
            ->assertForbidden();
    }

    public function test_owner_can_create_a_staff_account_without_setting_a_password(): void
    {
        $owner = User::factory()->create(['role' => User::ROLE_OWNER]);

        $response = $this->actingAs($owner)->post('http://admin.localhost/users', [
            'name' => 'Staf Baharu',
            'email' => 'staf.baharu@example.test',
            'role' => User::ROLE_STAFF,
            'is_active' => '1',
        ]);

        $response->assertRedirect('http://admin.localhost/users');
        $this->assertDatabaseHas('users', [
            'email' => 'staf.baharu@example.test',
            'role' => User::ROLE_STAFF,
        ]);

        $newUser = User::where('email', 'staf.baharu@example.test')->first();
        $this->assertFalse(\Illuminate\Support\Facades\Hash::check('password', $newUser->password));
    }

    public function test_owner_can_create_a_package(): void
    {
        $owner = User::factory()->create(['role' => User::ROLE_OWNER]);

        $response = $this->actingAs($owner)->post('http://admin.localhost/packages', [
            'name' => 'Pakej Test',
            'slug' => 'pakej-test',
            'price_ringgit' => '499.00',
            'is_active' => '1',
            'published_at' => '1',
        ]);

        $response->assertRedirect('http://admin.localhost/packages');
        $this->assertDatabaseHas('packages', [
            'slug' => 'pakej-test',
            'price_cents' => 49900,
        ]);
    }
}

<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_login_and_receive_permissions(): void
    {
        $this->seed();

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'admin@example.com',
            'password' => 'Admin@123456',
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.token_type', 'Bearer')
            ->assertJsonPath('data.user.email', 'admin@example.com');

        $this->assertContains('system.super', $response->json('data.user.permissions'));
    }

    public function test_authenticated_admin_can_load_dynamic_menus(): void
    {
        $this->seed();

        $token = $this->postJson('/api/v1/auth/login', [
            'email' => 'admin@example.com',
            'password' => 'Admin@123456',
        ])->json('data.access_token');

        $this->withToken($token)
            ->getJson('/api/v1/menus')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(21, 'data')
            ->assertJsonPath('data.0.title', '工作台');
    }

    public function test_organization_list_requires_authentication(): void
    {
        $this->getJson('/api/v1/organizations')
            ->assertUnauthorized()
            ->assertJsonPath('code', 'UNAUTHENTICATED');
    }
}

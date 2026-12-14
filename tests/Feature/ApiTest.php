<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Test kontrak dasar API yang TIDAK menyentuh database, sehingga aman dijalankan
 * kapan saja (tidak memakai RefreshDatabase). Test alur lengkap dengan database
 * khusus testing menyusul di FASE 12.
 */
class ApiTest extends TestCase
{
    public function test_health_endpoint_uses_consistent_format(): void
    {
        $this->getJson('/api/test')
            ->assertOk()
            ->assertJson(['success' => true, 'message' => 'API is working!']);
    }

    public function test_protected_endpoint_requires_token(): void
    {
        $this->getJson('/api/orders')
            ->assertStatus(401)
            ->assertJson(['success' => false]);
    }

    public function test_errors_are_json_even_without_accept_header(): void
    {
        $this->get('/api/orders')
            ->assertStatus(401)
            ->assertJson(['success' => false]);
    }

    public function test_login_validates_required_fields(): void
    {
        $this->postJson('/api/auth/login', [])
            ->assertStatus(422)
            ->assertJson(['success' => false])
            ->assertJsonValidationErrors(['email', 'password']);
    }

    public function test_register_validates_required_fields(): void
    {
        $this->postJson('/api/auth/register', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'password']);
    }

    public function test_unknown_api_route_returns_json_404(): void
    {
        $this->getJson('/api/route-yang-tidak-ada')
            ->assertStatus(404)
            ->assertJson(['success' => false]);
    }
}

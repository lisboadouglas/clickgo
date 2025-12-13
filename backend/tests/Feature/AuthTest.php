<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

uses(RefreshDatabase::class);

it('habilita para usuários logar e obter token JWT', function () {
    User::factory()->create([
        'email' => 'user@example.com',
        'password' => 'password@123'
    ]);

    $response = $this->postJson('/api/auth/login', [
        'email' => 'user@example.com',
        'password' => 'password@123'
    ]);

    $response->assertStatus(200)->assertJsonStructure([
        'access_token',
        'token_type',
        'expires_in'
    ]);
});

it('impede login com credenciais inválidas', function () {
    User::factory()->create([
        'name' => 'Test User',
        'email' => 'user@example.com',
        'password' => 'password@123'
    ]);
    $response = $this->postJson('/api/auth/login', [
        'email' => 'user@example.com',
        'password' => 'p@assword123#'
    ]);
    $response->assertStatus(401)->assertJson([
        'message' => 'Invalid credentials'
    ]);
});

it('bloqueia o acesso a rotas protegidas sem o token informado', function () {
    $this->getJson('/api/auth/user')->assertStatus(401);
});

it('retorna o usuário autenticado quando o token é valido', function () {
    $user = User::factory()->create([
        'name' => 'Test User',
        'email' => 'user@example.com',
        'password' => 'password@123'
    ]);

    $token = auth('api')->login($user);

    $this->withHeader('Authorization', 'Bearer ' . $token)
        ->getJson('/api/auth/user')
        ->assertStatus(200)
        ->assertJsonPath('data.id', $user->id)
        ->assertJsonPath('data.name', $user->name)
        ->assertJsonPath('data.email', $user->email);
});

it('atualiza o token JWT', function () {
    $user = User::factory()->create();

    $token = auth('api')->login($user);

    $response = $this->withHeader('Authorization', "Bearer {$token}")
        ->postJson('/api/auth/refresh');

    $response
        ->assertStatus(200)
        ->assertJsonStructure([
            'access_token',
            'token_type',
            'expires_in',
        ]);
});
it('faz logout do usuário invalidando o token JWT', function () {
    $user = User::factory()->create();

    $token = auth('api')->login($user);

    $this->withHeader('Authorization', "Bearer {$token}")
        ->postJson('/api/auth/logout')
        ->assertStatus(200);
    $this->withHeader('Authorization', "Bearer {$token}")
        ->getJson('/api/auth/user')
        ->assertStatus(401);
});

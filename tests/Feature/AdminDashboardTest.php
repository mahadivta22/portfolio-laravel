<?php

use App\Models\User;

test('unauthenticated guests are redirected from admin dashboard to login page', function () {
    $response = $this->get(route('admin.dashboard'));

    $response->assertStatus(302);
    $response->assertRedirect(route('admin.login'));
});

test('authenticated admin can access dashboard and see overview components', function () {
    $user = User::make([
        'id' => 1,
        'name' => 'Maha Divta Sembiring',
        'email' => 'divta@example.com',
    ]);

    $response = $this->actingAs($user)->get(route('admin.dashboard'));

    $response->assertStatus(200);
    $response->assertSee('Welcome Back');
    $response->assertSee('Maha Divta Sembiring');
    $response->assertSee('Portfolio Metrics');
    $response->assertSee('Recent Activities');
    $response->assertSee('Quick Actions');
    $response->assertSee('No Activities Recorded Yet');
    $response->assertSee('Pending Migration (Phase 3)');
});

test('home page and admin login remain functional without regressions', function () {
    $homeResponse = $this->get(route('home'));
    $homeResponse->assertStatus(200);

    $loginResponse = $this->get(route('admin.login'));
    $loginResponse->assertStatus(200);
});

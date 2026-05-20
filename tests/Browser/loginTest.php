<?php

use Illuminate\Support\Facades\Auth;
use App\Models\User;

test('login a user', function () {
    $user = User::factory()->create(['password' => 'Hamza123!']);
    visit('/login')

        ->fill('email', $user->email)
        ->fill('password', 'Hamza123!')
        ->click('@login-button')
        ->assertPathIs('/');
    $this->assertAuthenticated();
});

it('logs out a user', function () {
    $user = User::factory()->create();
    $this->actingAs($user);
    visit('/')->click('@logout-button');
    $this->assertGuest();
});

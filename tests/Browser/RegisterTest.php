<?php
use Illuminate\Support\Facades\Auth;
test('register a user', function () {
    visit('/register')
        ->fill('name', 'hamza')
        ->fill('email', 'hamza@hello.com')
        ->fill('password', 'Hamza123!')
        ->click('Create account')
        ->assertPathIs('/');
        $this->assertAuthenticated();

        expect(Auth::user())->toMatchArray([
            'name'=>'hamza',
            'email'=>'hamza@hello.com',
        ]);
});

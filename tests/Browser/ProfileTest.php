<?php

use App\Models\User;
use App\Notifications\EmailChanged;
use Illuminate\Support\Facades\Notification;

it('requires authentication', function () {
    $this->get(route('profile.edit'))->assertRedirect('/login');
});

it('edit a profile', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    visit(route('profile.edit'))
        ->assertValue('name', $user->name)
        ->fill('name', 'new name')
        ->assertValue('email', $user->email)
        ->fill('email', 'new@example.com')
        ->click('@update-profile-button')
        ->assertSee('Profile updated!');

    expect($user->fresh())->toMatchArray([
        'name' => 'new name',
        'email' => 'new@example.com',
    ]);

});

it('notifies the original email if updated', function () {
    $user = User::factory()->create();
    $this->actingAs($user);
    Notification::fake();
    $originalEmail = $user->email;

    visit(route('profile.edit'))
        ->assertValue('email', $user->email)
        ->fill('email', 'new@example.com')
        ->click('@update-profile-button')
        ->assertSee('Profile updated!');

    Notification::assertSentOnDemand(EmailChanged::class, fn (EmailChanged $notification, $routees, $notifiable) => $notifiable->routes['mail'] === $originalEmail);
});

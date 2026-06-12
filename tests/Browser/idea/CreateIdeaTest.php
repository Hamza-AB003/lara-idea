<?php

declare(strict_types=1);

use App\Models\User;

it('creates a new idea', function () {
    $this->actingAs($user = User::factory()->create());
    visit('/ideas')
        ->click('@create-idea-button')
        ->fill('title', 'some example')
        ->click('@button-status-completed')
        ->fill('description', 'an example description')
        ->fill('@new-link', 'http://laracast.com')
        ->click('@submit-new-link-button')
        ->fill('@new-link', 'http://yt.com')
        ->click('@submit-new-link-button')
        ->fill('@new-step', 'step1')
        ->click('@submit-new-step-button')
        ->fill('@new-step', 'step2')
        ->click('@submit-new-step-button')
        ->click('@submit-button')
        ->assertPathIs('/ideas');

    expect($idea = $user->ideas()->first())->toMatchArray([
        'title' => 'some example',
        'status' => 'completed',
        'description' => 'an example description',
        'links' => ['http://laracast.com', 'http://yt.com'],
    ]);

    expect($idea->steps)->toHaveCount(2);
});

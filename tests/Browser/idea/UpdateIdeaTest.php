<?php

declare(strict_types=1);

use App\Models\Idea;
use App\Models\User;

it('edits an existing idea', function () {

    $this->actingAs($user = User::factory()->create());

    $idea = Idea::factory()->for($user)->create();

    visit(route('idea.show', $idea))
        ->click('@edit-idea-button')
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
        ->assertRoute('idea.show', [$idea]);

    expect($idea = $user->ideas()->first())->toMatchArray([
        'title' => 'some example',
        'status' => 'completed',
        'description' => 'an example description',
        'links' => [$idea->links[0], 'http://laracast.com', 'http://yt.com'],
    ]);

    expect($idea->steps)->toHaveCount(2);
});

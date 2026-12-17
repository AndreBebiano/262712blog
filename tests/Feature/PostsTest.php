<?php

use App\Models\Post;
use App\Models\User;
use Livewire\Livewire;

test('guests are redirected from the posts page', function () {
    $this->get(route('posts.index'))
        ->assertRedirect(route('login'));
});

test('authenticated users see all 15 posts', function () {
    $this->actingAs(User::factory()->create());

    $posts = Post::factory(15)->sequence(
        fn ($sequence) => [
            'title' => 'Post '.$sequence->index,
            'content' => 'Conteúdo do post '.$sequence->index,
        ],
    )->create();

    $response = $this->get(route('posts.index'))->assertOk();

    foreach ($posts as $post) {
        $response->assertSeeText($post->title)
            ->assertSeeText($post->content);
    }
});

test('authenticated users can create a post from the modal', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test('post.create')
        ->set('form.title', 'Novo post')
        ->set('form.content', 'Conteúdo criado através do modal.')
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('posts', [
        'title' => 'Novo post',
        'content' => 'Conteúdo criado através do modal.',
    ]);
});

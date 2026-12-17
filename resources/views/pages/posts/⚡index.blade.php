<?php

use App\Models\Post;
use Flux\Flux;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Posts')] class extends Component
{
    public string $title = '';

    public string $content = '';

    #[Computed]
    public function posts(): Collection
    {
        return Post::query()->latest()->get();
    }

    public function createPost(): void
    {
        $validated = $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ]);

        Post::create($validated);

        $this->reset('title', 'content');
        unset($this->posts);

        Flux::modal('create-post')->close();
        Flux::toast(variant: 'success', text: __('Post created successfully.'));
    }
};
?>
<main class="mx-auto max-w-4xl space-y-6 p-6">
    <header class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold">Posts</h1>

        <flux:modal.trigger name="create-post">
            <flux:button variant="primary" icon="plus">Novo post</flux:button>
        </flux:modal.trigger>
    </header>

    <section class="divide-y divide-zinc-200 dark:divide-zinc-700">
        @forelse ($this->posts as $post)
            <article wire:key="{{ $post->id }}" class="space-y-2 py-5">
                <h2 class="text-lg font-medium">{{ $post->title }}</h2>
                <p class="whitespace-pre-line text-sm text-zinc-600 dark:text-zinc-300">{{ $post->content }}</p>
            </article>
        @empty
            <p class="py-5 text-sm text-zinc-600 dark:text-zinc-300">Ainda não existem posts.</p>
        @endforelse
    </section>

    <livewire:post.create />
</main>

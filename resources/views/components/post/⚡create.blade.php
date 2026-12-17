<?php

use Livewire\Component;
use App\Livewire\Forms\PostForm;
use Flux\Flux;

new class extends Component
{
    public PostForm $form;

    public function save(): void
    {
        $this->form->store();
        Flux::modal('create-post')->close();
        Flux::toast(variant: 'success', text: __('Post created successfully.'));
        $this->redirectRoute('posts.index', navigate: true);
    }
};
?>

<div>
    <flux:modal name="create-post" class="md:w-[32rem]">
        <form class="space-y-6" wire:submit.prevent="save">
            <flux:heading size="lg">Criar post</flux:heading>

            <flux:input
                label="Title"
                placeholder="Enter post title..."
                wire:model="form.title"
                class="dark:bg-zinc-900" />
            <flux:textarea wire:model="form.content" label="Conteúdo" rows="6" required />

            <div class="flex justify-end gap-3">
                <flux:modal.close>
                    <flux:button type="button" variant="ghost">Cancelar</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary">Publicar</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
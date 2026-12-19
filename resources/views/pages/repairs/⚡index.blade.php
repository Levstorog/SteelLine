<?php

use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Мои заявки на ремонт')] class extends Component {
    public function with(): array
    {
        return [
            'repairs' => auth()->user()->repairs()->with('status')->latest()->get(),
        ];
    }
};
?>

<div class="mx-auto max-w-4xl">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <flux:heading size="xl">Мои заявки на ремонт</flux:heading>

        <flux:button :href="route('repairs.create')" wire:navigate variant="primary">
            Подать заявку
        </flux:button>
    </div>

    @if (session('status'))
        <flux:callout variant="success" icon="check-circle" class="mb-6">
            <flux:callout.heading>{{ session('status') }}</flux:callout.heading>
        </flux:callout>
    @endif

    @if ($repairs->isEmpty())
        <p class="py-12 text-center text-zinc-500">
            У вас пока нет поданных заявок на ремонт.
        </p>
    @else
        <div class="space-y-4">
            @foreach ($repairs as $repair)
                <x-repair-card :$repair />
            @endforeach
        </div>
    @endif
</div>

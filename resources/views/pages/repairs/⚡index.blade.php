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
    public function cancel(int $repairId): void
{
    $user = auth()->user();

    $repair = $user->repairs()->with('status')->findOrFail($repairId);

    abort_unless($repair->status->title === \App\Models\Status::NEW, 403);

    $repair->delete();

    \Flux\Flux::toast(variant: 'success', text: 'Заявка №' . $repairId . ' отозвана.');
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
                <x-repair-card :$repair :wire:key="'user-repair-' . $repair->id">
                    @if ($repair->status->title === \App\Models\Status::NEW)
                    <x-slot:actions>
                        <div class="mt-4 flex justify-end border-t border-zinc-200 pt-4 dark:border-zinc-700">
                            <flux:button wire:click="cancel({{ $repair->id }})" wire:confirm="Вы уверены, что хотите отозвать заявку?" size="sm" variant="danger">
                                Отозвать
                            </flux:button>
                        </div>
                        </x-slot:actions>
                    @endif
                </x-repair-card>
            @endforeach

        </div>
    @endif
</div>

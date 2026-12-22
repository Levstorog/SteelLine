<?php

use App\Models\Repair;
use App\Models\Status;
use Livewire\Attributes\Title;
use Livewire\Component;
use Flux\Flux;

new #[Title('Все заявки')] class extends Component {
    public array $statusIds = [];

    public array $comments = [];

    public function mount(): void
    {
        foreach (Repair::all() as $repair) {
            $this->statusIds[$repair->id] = $repair->status_id;
            $this->comments[$repair->id] = (string) $repair->comment;
        }
    }

    public string $priorityFilter = '';

    public function with(): array
    {
        $query = Repair::with(['user', 'status'])
            ->when($this->priorityFilter !== '', fn ($q) => $q->where('priority', $this->priorityFilter))
            ->orderByRaw("CASE WHEN priority = 'аварийный' THEN 0 ELSE 1 END")
            ->orderBy('date');

        return [
            'repairs' => $query->get(),
            'statuses' => Status::orderBy('id')->get(),
        ];
    }


    public function save(int $repairId): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $repair = Repair::findOrFail($repairId);
        $status = Status::findOrFail($this->statusIds[$repairId] ?? 0);
        $rejected = $status->title === Status::REJECTED;

        $this->validate(
            ["comments.$repairId" => [$rejected ? 'required' : 'nullable', 'string', 'max:500']],
            ["comments.$repairId.required" => 'Укажите причину отклонения заявки.'],
        );

        $newComment = trim($this->comments[$repairId] ?? '') ?: null;
        $changed = $repair->status_id !== $status->id || $repair->comment !== $newComment;

        $repair->update([
            'status_id' => $status->id,
            'comment' => $newComment,
        ]);

        if ($changed) {
            $repair->histories()->create([
                'user_id' => auth()->id(),
                'status_id' => $status->id,
                'comment' => $newComment,
            ]);
        }



        Flux::toast(variant: 'success', text: 'Заявка №' . $repair->id . ' сохранена');
    }
};
?>

<div class="mx-auto max-w-4xl">
    <div class="flex justify-between">

        <flux:heading size="xl" class="mb-6">Все заявки на ремонт</flux:heading>
        
        <div class="w-full sm:w-56">
            <flux:select wire:model.live="priorityFilter" aria-label="Фильтр по приоритету">
                <flux:select.option value="">Все приоритеты</flux:select.option>
                @foreach (\App\Models\Repair::PRIORITIES as $priority)
                <flux:select.option :value="$priority">{{ $priority }}</flux:select.option>
                @endforeach
            </flux:select>
        </div>
    </div>
    @if ($repairs->isEmpty())
        <p class="py-12 text-center text-zinc-500">
            Заявок на ремонт пока нет.
        </p>
    @else
        <div class="space-y-4">
            @foreach ($repairs as $repair)
                <x-repair-card :$repair :wire:key="'repair-' . $repair->id">
                    <dt class="text-zinc-500">Сотрудник</dt>
                    <dd>{{ trim("{$repair->user->lastname} {$repair->user->firstname} {$repair->user->middlename}") }}</dd>

                    <dt class="text-zinc-500">Телефон</dt>
                    <dd>{{ $repair->user->tel }}</dd>

                    <dt class="text-zinc-500">Email</dt>
                    <dd>{{ $repair->user->email }}</dd>

                    <x-slot:actions>
                        <form wire:submit="save({{ $repair->id }})" class="mt-4 grid gap-3 border-t border-zinc-200 pt-4 sm:grid-cols-[12rem_1fr_auto] sm:items-start dark:border-zinc-700">
                            <flux:select wire:model="statusIds.{{ $repair->id }}" size="sm" aria-label="Статус заявки №{{ $repair->id }}">
                                @foreach ($statuses as $status)
                                    <flux:select.option :value="$status->id">{{ $status->title }}</flux:select.option>
                                @endforeach
                            </flux:select>

                            <flux:input wire:model="comments.{{ $repair->id }}" size="sm" aria-label="Комментарий к заявке №{{ $repair->id }}"
                                placeholder="Комментарий (обязателен при отклонении)" />

                            <flux:button type="submit" size="sm" variant="primary">Сохранить</flux:button>

                            <flux:error name="comments.{{ $repair->id }}" class="sm:col-span-3" />
                        </form>
                    </x-slot:actions>
                </x-repair-card>
            @endforeach
        </div>
    @endif
</div>

@props(['repair'])

@php
    $priorityColor = match ($repair->priority) {
        'аварийный' => 'red',
        'срочный' => 'amber',
        default => 'zinc',
    };

    $color = match ($repair->status->title) {
        'в работе' => 'blue',
        'выполнена' => 'green',
        'отклонена' => 'red',
        default => 'zinc',
    };
@endphp

<div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-xs dark:border-zinc-700 dark:bg-zinc-900">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <flux:heading size="lg">
                {{ $repair->equipment }}, инв. № {{ $repair->inventory }}
            </flux:heading>
            <p class="mt-1 text-sm text-zinc-500">
                {{ $repair->workshop }} • {{ $repair->date->format('d.m.Y') }}
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <flux:badge :color="$priorityColor">{{ $repair->priority }}</flux:badge>
            <flux:badge :color="$color">{{ $repair->status->title }}</flux:badge>
        </div>
    </div>

    <dl class="mt-4 grid grid-cols-1 gap-x-4 gap-y-2 text-sm sm:grid-cols-[12rem_1fr]">
        {{ $slot }}

        <dt class="text-zinc-500">Описание неисправности</dt>
        <dd class="break-words">{{ $repair->description }}</dd>

        @if ($repair->comment)
            <dt class="text-zinc-500">Комментарий механика</dt>
            <dd class="break-words">{{ $repair->comment }}</dd>
        @endif
    </dl>

    {{ $actions ?? '' }}
</div>

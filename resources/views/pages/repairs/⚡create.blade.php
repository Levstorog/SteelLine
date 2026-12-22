<?php

use App\Models\Repair;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Заявка на ремонт')] class extends Component {
    public string $workshop = '';
    public string $equipment = '';
    public string $inventory = '';
    public string $priority = Repair::PRIORITIES[0];
    public string $date = '';
    public string $description = '';

    protected function rules(): array
    {
        return [
            'workshop' => ['required', Rule::in(Repair::WORKSHOPS)],
            'equipment' => [Rule::exists('equipment', 'title')->where('workshop', $this->workshop), Rule::in(Repair::EQUIPMENT)],
            'inventory' => ['required', 'regex:/^\d{6}$/'],
            'priority' => ['required', Rule::in(Repair::PRIORITIES)],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'description' => ['required', 'string', 'min:10', 'max:1000'],
        ];
    }

    public function save(Request $request)
    {
        $validated = $this->validate();

        $status = Status::where('title', Status::NEW)->firstOrFail();

        $request->user()->repairs()->create([
            ...$validated,
            'status_id' => $status->id,
        ]);

        session()->flash('status', 'Заявка на ремонт успешно подана.');

        return $this->redirectRoute('repairs.index', navigate: true);
    }
    public function updatedWorkshop(): void
    {
        $this->equipment = '';
        $this->inventory = '';
    }

    public function updatedEquipment(string $value): void
    {
        $item = \App\Models\Equipment::where('workshop', $this->workshop)
            ->where('title', $value)
            ->first();

        if ($item) {
            $this->inventory = $item->inventory;
        }
    }

    public function with(): array
    {
        return [
            'equipmentList' => $this->workshop
                ? \App\Models\Equipment::where('workshop', $this->workshop)->pluck('title')
                : collect(),
        ];
    }

};
?>

<div class="mx-auto max-w-2xl">
    <flux:heading size="xl" class="mb-6">Заявка на ремонт</flux:heading>

    <form wire:submit="save" class="grid grid-cols-1 gap-6 sm:grid-cols-2">
        <flux:select wire:model.live="workshop" label="Цех" placeholder="Выберите цех" required>
            @foreach (Repair::WORKSHOPS as $equipmentList)
                <flux:select.option :value="$equipmentList">{{ $equipmentList }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:select wire:model.live="equipment" label="Оборудование" placeholder="Выберите оборудование" required>
            @foreach (Repair::EQUIPMENT as $equipmentList)
                <flux:select.option :value="$equipmentList">{{ $equipmentList }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:input wire:model="inventory" label="Инвентарный номер" description="6 цифр с таблички на оборудовании"
            inputmode="numeric" pattern="\d{6}" maxlength="6" placeholder="004512" required />

        <flux:input wire:model="date" type="date" label="Желаемая дата ремонта" :min="now()->toDateString()" required />

        <div class="sm:col-span-2">
            <flux:radio.group wire:model="priority" label="Приоритет">
                @foreach (Repair::PRIORITIES as $item)
                    <flux:radio :value="$item" :label="$item" />
                @endforeach
            </flux:radio.group>
        </div>

        <div class="sm:col-span-2">
            <flux:textarea wire:model="description" label="Описание неисправности" rows="4" minlength="10"
                maxlength="1000" placeholder="Опишите, что произошло и какие признаки неисправности наблюдаются"
                required />
        </div>

        <div class="flex flex-col-reverse gap-3 sm:col-span-2 sm:flex-row sm:justify-end">
            <flux:button :href="route('repairs.index')" wire:navigate variant="ghost">
                Отмена
            </flux:button>
            <flux:button type="submit" variant="primary">
                Подать заявку
            </flux:button>
        </div>
    </form>
</div>


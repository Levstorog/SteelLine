<?php

use App\Models\Repair;
use App\Models\Status;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed();
    $this->admin = User::where('login', 'administrator')->first();
    $this->user = User::factory()->create(['login' => 'ivan']);
});

function makeRepair(User $user, array $attributes = []): Repair
{
    return $user->repairs()->create([
        'workshop' => Repair::WORKSHOPS[0],
        'equipment' => Repair::EQUIPMENT[0],
        'inventory' => '004512',
        'priority' => Repair::PRIORITIES[0],
        'date' => now()->addDay(),
        'description' => 'Течь в системе охлаждения',
        'status_id' => Status::where('title', Status::NEW)->value('id'),
        ...$attributes,
    ]);
}

test('статусы соответствуют ТЗ', function () {
    expect(Status::orderBy('id')->pluck('title')->all())->toEqual(['новая', 'в работе', 'выполнена', 'отклонена']);
});

test('главная ведёт на вход, страницы входа и регистрации открываются', function () {
    $this->get('/')->assertRedirect('/login');
    $this->get('/login')->assertOk();
    $this->get('/register')->assertOk();
});

test('регистрация: роль не подменить, сотрудник попадает в «Мои заявки»', function () {
    $response = $this->post('/register', [
        'lastname' => 'Петров',
        'firstname' => 'Пётр',
        'middlename' => 'Петрович',
        'tel' => '+79991112233',
        'email' => 'petrov@example.com',
        'login' => 'petrov',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'admin',
    ]);

    $response->assertRedirect('/dashboard');
    $this->followRedirects($response)->assertSee('Мои заявки на ремонт');

    $created = User::where('login', 'petrov')->first();
    expect($created)->not->toBeNull();
    expect($created->role)->toBe('user');
});

test('регистрация: повторные логин и email отклоняются', function () {
    $this->post('/register', [
        'lastname' => 'Иванов',
        'firstname' => 'Иван',
        'tel' => '+79990001122',
        'email' => $this->user->email,
        'login' => 'ivan',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertSessionHasErrors(['login', 'email']);
});

test('вход: неверный пароль — сообщение на русском; administrator попадает в панель механика', function () {
    $this->from('/login')->post('/login', [
        'login' => 'administrator',
        'password' => 'wrong-password',
    ])->assertSessionHasErrors(['login' => 'Неверный логин или пароль.']);

    $response = $this->post('/login', [
        'login' => 'administrator',
        'password' => 'administrator',
    ]);

    $response->assertRedirect('/dashboard');
    $this->followRedirects($response)->assertSee('Все заявки на ремонт');
});

test('разграничение доступа', function () {
    $this->get('/repairs')->assertRedirect('/login');
    $this->get('/admin/repairs')->assertRedirect('/login');
    $this->actingAs($this->user)->get('/admin/repairs')->assertForbidden();
    $this->actingAs($this->admin)->get('/repairs')->assertForbidden();
    $this->actingAs($this->admin)->get('/repairs/create')->assertForbidden();
});

test('создание заявки: проверка данных и статус «новая»', function () {
    Livewire::actingAs($this->user)->test('pages::repairs.create')
        ->set('inventory', '12ab')
        ->set('date', now()->subDay()->toDateString())
        ->set('description', 'мало')
        ->call('save')
        ->assertHasErrors(['workshop', 'equipment', 'inventory', 'date', 'description']);

    Livewire::actingAs($this->user)->test('pages::repairs.create')
        ->set('workshop', Repair::WORKSHOPS[0])
        ->set('equipment', Repair::EQUIPMENT[1])
        ->set('inventory', '004512')
        ->set('priority', Repair::PRIORITIES[1])
        ->set('date', now()->addDay()->toDateString())
        ->set('description', 'Посторонний шум в редукторе при запуске')
        ->call('save')
        ->assertHasNoErrors()
        ->assertRedirect(route('repairs.index'));

    $repair = Repair::first();
    expect($repair)->not->toBeNull();
    expect($repair->user_id)->toBe($this->user->id);
    expect($repair->status->title)->toBe('новая');
});

test('сотрудник видит только свои заявки', function () {
    $otherUser = User::factory()->create(['login' => 'sidorov']);
    makeRepair($this->user, ['inventory' => '111111']);
    makeRepair($otherUser, ['inventory' => '222222']);

    $this->actingAs($this->user)->get('/repairs')
        ->assertSee('111111')
        ->assertDontSee('222222');
});

test('администратор видит данные сотрудника и меняет статус', function () {
    $repair = makeRepair($this->user);
    $inWork = Status::where('title', 'в работе')->value('id');

    $this->actingAs($this->admin)->get('/admin/repairs')
        ->assertSee([$this->user->lastname, $this->user->tel, $this->user->email]);

    Livewire::actingAs($this->admin)->test('pages::admin.repairs')
        ->set("statusIds.{$repair->id}", $inWork)
        ->set("comments.{$repair->id}", 'Бригада выехала')
        ->call('save', $repair->id)
        ->assertHasNoErrors();

    expect($repair->fresh()->status->title)->toBe('в работе');
    expect($repair->fresh()->comment)->toBe('Бригада выехала');
});

test('отклонить заявку можно только с причиной, сотрудник её видит', function () {
    $repair = makeRepair($this->user);
    $rejected = Status::where('title', Status::REJECTED)->value('id');

    Livewire::actingAs($this->admin)->test('pages::admin.repairs')
        ->set("statusIds.{$repair->id}", $rejected)
        ->call('save', $repair->id)
        ->assertHasErrors("comments.{$repair->id}");
    expect($repair->fresh()->status->title)->toBe('новая');

    Livewire::actingAs($this->admin)->test('pages::admin.repairs')
        ->set("statusIds.{$repair->id}", $rejected)
        ->set("comments.{$repair->id}", 'Оборудование списано')
        ->call('save', $repair->id)
        ->assertHasNoErrors();
    expect($repair->fresh()->status->title)->toBe('отклонена');

    $this->actingAs($this->user)->get('/repairs')
        ->assertSee(['отклонена', 'Комментарий механика', 'Оборудование списано']);
});

test('сотрудник не может вызвать сохранение статуса', function () {
    $repair = makeRepair($this->user);
    $inWork = Status::where('title', 'в работе')->value('id');

    Livewire::actingAs($this->user)->test('pages::admin.repairs')
        ->set("statusIds.{$repair->id}", $inWork)
        ->call('save', $repair->id)
        ->assertForbidden();
});

test('профиль открывается и сохраняет ФИО', function () {
    $this->actingAs($this->user)->get('/settings/profile')->assertOk();

    Livewire::actingAs($this->user)->test('pages::settings.profile')
        ->set('lastname', 'Смирнов')
        ->set('firstname', 'Алексей')
        ->set('middlename', 'Игоревич')
        ->set('tel', '+79998887766')
        ->set('email', $this->user->email)
        ->call('updateProfileInformation')
        ->assertHasNoErrors();

    $this->user->refresh();
    expect($this->user->lastname)->toBe('Смирнов');
    expect($this->user->firstname)->toBe('Алексей');
    expect($this->user->tel)->toBe('+79998887766');
});

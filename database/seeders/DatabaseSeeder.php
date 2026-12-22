<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Status;
use App\Models\Equipment;
use Illuminate\Support\Facades\Hash;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (Status::TITLES as $title) {
            Status::firstOrCreate(['title' => $title]);
        }

        $admin = User::firstOrNew(['login' => 'administrator']);
        $admin->forceFill([
            'lastname' => 'Администратор',
            'firstname' => 'Администратор',
            'middlename' => null,
            'tel' => '+79000000000',
            'email' => 'admin@steelline.ru',
            'password' => Hash::make('administrator'),
            'role' => 'admin',
        ])->save();



        Equipment::firstOrCreate(
            ['inventory' => '004512'],
            ['workshop' => 'Доменный цех', 'title' => 'Доменная печь №1']);
        Equipment::firstOrCreate([
            'inventory' => '004513'],
            ['workshop' => 'Доменный цех', 'title' => 'Мостовой кран']);
        Equipment::firstOrCreate([
            'inventory' => '007821'],
            ['workshop' => 'Сталеплавильный цех', 'title' => 'Конвертер №2']);
        Equipment::firstOrCreate([
            'inventory' => '009104'],
            ['workshop' => 'Прокатный цех', 'title' => 'Прокатный стан']);
        Equipment::firstOrCreate([
            'inventory' => '003319'],
            ['workshop' => 'Литейный цех', 'title' => 'Ленточный конвейер']);

    }
}

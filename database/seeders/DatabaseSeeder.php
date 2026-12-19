<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Status;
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

    }
}

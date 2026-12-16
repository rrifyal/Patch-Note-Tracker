<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@patchnote.test'],
            ['name' => 'Admin Patch Note', 'password' => Hash::make('admin123')],
        );

        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Demo User', 'password' => Hash::make('password')],
        );

        $this->call(PatchNoteSeeder::class);
    }
}

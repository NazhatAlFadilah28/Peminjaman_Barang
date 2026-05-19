<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Barang;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([BarangSeeder::class]);

        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@barangku.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
    }
}

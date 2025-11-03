<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\News;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat admin
        $admin = User::firstOrCreate(
    ['email' => 'admin@example.com'],
    [
        'name' => 'Admin',
        'password' => Hash::make('password123'),
        'role' => 'admin',
    ]);

        // Buat user biasa
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password321'),
            'role' => 'user',
        ]);

        // Buat 1 news sample oleh admin
        News::create([
            'title' => 'Sample News',
            'content' => 'Ini adalah konten berita contoh.',
            'user_id' => $admin->id,
            'image' => null, // bisa diisi path image jika mau
        ]);
    }
}

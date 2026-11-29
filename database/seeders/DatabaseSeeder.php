<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Book;
use App\Models\Member;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Perpustakaan',
            'email' => 'admin@perpus.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Petugas Sirkulasi',
            'email' => 'petugas@perpus.test',
            'password' => Hash::make('password123'),
            'role' => 'petugas',
        ]);

        $cat1 = Category::create(['name' => 'Pemrograman', 'description' => 'Buku seputar coding dan rekayasa perangkat lunak']);
        $cat2 = Category::create(['name' => 'Basis Data', 'description' => 'Buku perancangan database dan SQL']);

        Book::create([
            'category_id' => $cat1->id,
            'title' => 'Panduan Praktis Laravel 11',
            'author' => 'Budi Raharjo',
            'isbn' => '978-602-001-01',
            'stock' => 5,
        ]);

        Book::create([
            'category_id' => $cat2->id,
            'title' => 'Mastering MySQL & MariaDB',
            'author' => 'Andi Pratama',
            'isbn' => '978-602-001-02',
            'stock' => 3,
        ]);

        Member::create([
            'member_code' => 'MHS-001',
            'name' => 'Ahmad Fauzi',
            'phone' => '081234567890',
            'address' => 'Jl. Andi Djemma, Palopo',
        ]);
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category; // Tambahkan ini agar sistem mengenali Model Category

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Masukkan data kategori sesuai tugas "Lapor Pak!"
        Category::insert([
            ['name' => 'IT & Jaringan'],
            ['name' => 'Kebersihan'],
            ['name' => 'Fasilitas Kelas'],
        ]);
    }
}
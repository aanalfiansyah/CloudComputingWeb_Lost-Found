<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Location;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Admin User
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@admin.com',
            'role' => 'admin',
            'password' => Hash::make('admin123'),
        ]);

        // Student User
        User::create([
            'name' => 'Mahasiswa Demo',
            'email' => 'student@student.com',
            'student_id' => '123456789',
            'role' => 'student',
            'password' => Hash::make('student123'),
        ]);

        // Categories
        $categories = [
            ['name' => 'Elektronik', 'description' => 'HP, Laptop, Tablet, dll'],
            ['name' => 'Dokumen', 'description' => 'KTP, KTM, SIM, dll'],
            ['name' => 'Tas & Dompet', 'description' => 'Tas, dompet, ransel, dll'],
            ['name' => 'Aksesoris', 'description' => 'Jam, kacamata, perhiasan, dll'],
            ['name' => 'Kunci', 'description' => 'Kunci motor, mobil, rumah, dll'],
            ['name' => 'Alat Tulis', 'description' => 'Pulpen, buku, dll'],
            ['name' => 'Pakaian', 'description' => 'Jaket, sepatu, dll'],
            ['name' => 'Lainnya', 'description' => 'Barang lain yang tidak masuk kategori'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Locations
        $locations = [
            ['name' => 'Gedung A Lt. 1', 'description' => 'Lantai 1 Gedung A'],
            ['name' => 'Gedung A Lt. 2', 'description' => 'Lantai 2 Gedung A'],
            ['name' => 'Gedung B Lt. 1', 'description' => 'Lantai 1 Gedung B'],
            ['name' => 'Perpustakaan', 'description' => 'Area perpustakaan kampus'],
            ['name' => 'Kantin', 'description' => 'Area kantin'],
            ['name' => 'Parkiran', 'description' => 'Area parkir'],
            ['name' => 'Lab Komputer', 'description' => 'Laboratorium komputer'],
            ['name' => 'Ruang Kelas', 'description' => 'Area ruang kelas'],
        ];

        foreach ($locations as $location) {
            Location::create($location);
        }
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dentist;

class DentistSeeder extends Seeder
{
    public function run(): void
    {
        Dentist::create([
            'name' => 'drg. Sarah Amelia, Sp.Ort',
            'specialization' => 'Orthodontics',
            'services' => 'Dental, Scaling, Konsultasi',
            'rating' => 4.7,
            'reviews_count' => 2700,
            'distance' => 5,
            'image_url' => 'https://i.pravatar.cc/150?img=21'
        ]);

        Dentist::create([
            'name' => 'drg. Budi Santoso, Sp.BM',
            'specialization' => 'Oral Surgery',
            'services' => 'Cetak Gigi, Implan, Operasi',
            'rating' => 4.9,
            'reviews_count' => 1200,
            'distance' => 3,
            'image_url' => 'https://i.pravatar.cc/150?img=12'
        ]);
    }
}
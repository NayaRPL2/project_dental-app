<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DentalController extends Controller
{
    public function nearby(Request $request)
    {
        // 1. Data lengkap semua dokter gigi (simulasi database)
        $allDentists = [
            [
                'name' => 'drg. Sarah Amelia, Sp.Ort',
                'specialty' => 'Dental, Scaling, Konsultasi',
                'rating' => '4.7',
                'reviews' => '2700',
                'distance' => '~5km',
                'image' => 'https://i.pravatar.cc/100?img=21'
            ],
            [
                'name' => 'drg. Budi Santoso, Sp.BM',
                'specialty' => 'Cetak Gigi, Implan, Operasi, Oral Surgery',
                'rating' => '4.9',
                'reviews' => '1200',
                'distance' => '~3km',
                'image' => 'https://i.pravatar.cc/100?img=12'
            ],
            [
                'name' => 'drg. Hendra Wijaya, Sp.KGA',
                'specialty' => 'Pediatric, Behel Anak, Konsultasi',
                'rating' => '4.8',
                'reviews' => '950',
                'distance' => '~4km',
                'image' => 'https://i.pravatar.cc/100?img=33'
            ],
            [
                'name' => 'drg. Linda Permata, Sp.RKG',
                'specialty' => 'Whitening, General Checkup, Pemutihan Gigi',
                'rating' => '4.9',
                'reviews' => '1800',
                'distance' => '~2km',
                'image' => 'https://i.pravatar.cc/100?img=47'
            ],
        ];

        // 2. Ambil kata kunci dari form search input / tombol tag
        $query = $request->input('query');

        // 3. Filter data berdasarkan nama atau spesialisasi/layanan
        if ($query) {
            $filteredDentists = array_filter($allDentists, function ($dentist) use ($query) {
                return str_contains(strtolower($dentist['name']), strtolower($query)) || 
                       str_contains(strtolower($dentist['specialty']), strtolower($query));
            });
        } else {
            // Jika tidak ada pencarian, tampilkan semua dokter
            $filteredDentists = $allDentists;
        }

        // 4. Kirim data hasil filter ke halaman blade view
        return view('dental.nearby', [
            'dentists' => $filteredDentists,
            'query' => $query
        ]);
    }
}
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// Master dummy data dokter untuk halaman nearby (Sudah dilengkapi ID)
$allDentists = [
    [
        'id' => 1,
        'name' => 'drg. Sarah Amelia, Sp.Ort',
        'specialty' => 'General Checkup, Scaling, Orthodontics, Konsultasi',
        'rating' => '4.7',
        'reviews' => '2700',
        'distance' => '~5km',
        'image' => 'https://i.pinimg.com/736x/da/92/56/da9256b9faa75478af8c42b02d895e11.jpg'
    ],
    [
        'id' => 2,
        'name' => 'drg. Budi Santoso, Sp.BM',
        'specialty' => 'Extraction, Prosthodontics, Oral Surgery, Implan, Operasi',
        'rating' => '4.9',
        'reviews' => '1200',
        'distance' => '~3km',
        'image' => 'https://i.pinimg.com/736x/34/2c/c7/342cc740feca7cc553c51d1c035e1516.jpg'
    ],
    [
        'id' => 3,
        'name' => 'drg. Hendra Wijaya, Sp.KGA',
        'specialty' => 'Pediatric, Behel Anak, Konsultasi Gigi Anak',
        'rating' => '4.8',
        'reviews' => '950',
        'distance' => '~4km',
        'image' => 'https://i.pinimg.com/736x/50/01/6a/50016a8c9ef67cd3dbf61f9097cbf942.jpg'
    ],
    [
        'id' => 4,
        'name' => 'drg. Linda Permata, Sp.RKG',
        'specialty' => 'General Checkup, Whitening, Pemutihan Gigi, Perawatan Rutin',
        'rating' => '4.9',
        'reviews' => '1800',
        'distance' => '~2km',
        'image' => 'https://i.pinimg.com/736x/ea/4e/f5/ea4ef592e813ab05f41930ba71e8aa97.jpg'
    ],
];

// ==========================================
// --- AKSES LANGSUNG TANPA PREFIX DENTAL ---
// ==========================================

Route::get('/', function () {
    return view('dental.onboarding');
});

Route::get('/onboarding', function () {
    return view('dental.onboarding');
});

Route::get('/homepage', function () {
    return view('dental.homepage');
});

Route::get('/search', function () {
    return view('dental.search');
});

Route::get('/nearby', function (Request $request) use ($allDentists) {
    $query = $request->query('query');
    if ($query) {
        $filteredDentists = array_filter($allDentists, function ($dentist) use ($query) {
            return str_contains(strtolower($dentist['name']), strtolower($query)) || 
                   str_contains(strtolower($dentist['specialty']), strtolower($query));
        });
    } else {
        $filteredDentists = $allDentists;
    }
    return view('dental.nearby', ['dentists' => $filteredDentists, 'query' => $query]);
});


// ==========================================
// ---    AKSES DENGAN PREFIX DENTAL      ---
// ==========================================

// Jalur untuk menampilkan halaman pendaftaran / signup (Join Now)
Route::get('/dental/signup', function () {
    return view('dental.signup'); // Mengarah ke resources/views/signup.blade.php
});

// Jalur untuk menampilkan halaman login
Route::get('/dental/login', function () {
    return view('dental.login'); // Mengarah ke resources/views/dental/login.blade.php
});

Route::get('/dental/onboarding', function () {
    return view('dental.onboarding');
});

Route::get('/dental/homepage', function () {
    return view('dental.homepage');
});

Route::get('/dental/search', function () {
    return view('dental.search');
});

Route::get('/dental/nearby', function (Request $request) use ($allDentists) {
    $query = $request->query('query');
    if ($query) {
        $filteredDentists = array_filter($allDentists, function ($dentist) use ($query) {
            return str_contains(strtolower($dentist['name']), strtolower($query)) || 
                   str_contains(strtolower($dentist['specialty']), strtolower($query));
        });
    } else {
        $filteredDentists = $allDentists;
    }
    // Menggunakan fungsi array_values untuk mengatur ulang indeks array setelah difilter
    return view('dental.nearby', ['dentists' => array_values($filteredDentists), 'query' => $query]);
});

// ==========================================
// ---       PROSES FORM & CHECKOUT       ---
// ==========================================

// RUTE BARU: Untuk memproses tombol login/sign-in saat diklik
Route::post('/dental/login', function (Request $request) {
    // Untuk sementara, kita langsung lempar/arahkan ke halaman homepage jika berhasil login
    return redirect('/dental/homepage');
});

// Halaman Form Pemesanan / Booking Berdasarkan ID Dokter
Route::get('/dental/book/{id}', function ($id) {
    $allDentists = [
        1 => ['name' => 'drg. Sarah Amelia, Sp.Ort', 'specialty' => 'Orthodontics', 'price' => 150000, 'image' => 'https://i.pinimg.com/736x/da/92/56/da9256b9faa75478af8c42b02d895e11.jpg'],
        2 => ['name' => 'drg. Budi Santoso, Sp.BM', 'specialty' => 'Oral Surgery', 'price' => 300000, 'image' => 'https://i.pinimg.com/736x/34/2c/c7/342cc740feca7cc553c51d1c035e1516.jpg'],
        3 => ['name' => 'drg. Hendra Wijaya, Sp.KGA', 'specialty' => 'Pediatric', 'price' => 200000, 'image' => 'https://i.pinimg.com/736x/50/01/6a/50016a8c9ef67cd3dbf61f9097cbf942.jpg'],
        4 => ['name' => 'drg. Linda Permata, Sp.RKG', 'specialty' => 'Whitening', 'price' => 250000, 'image' => 'https://i.pinimg.com/736x/ea/4e/f5/ea4ef592e813ab05f41930ba71e8aa97.jpg'],
    ];

    // Jika ID tidak ditemukan, otomatis dialihkan ke dokter pertama (ID 1)
    $dentist = $allDentists[$id] ?? $allDentists[1];

    return view('dental.book', ['dentist' => $dentist]);
});

// Halaman Respon Sukses Setelah Mengirimkan Form Checkout
Route::post('/dental/checkout', function (Request $request) {
    return view('dental.success', [
        'doctor' => $request->input('doctor_name'),
        'date' => $request->input('date'),
        'time' => $request->input('time'),
    ]);
});
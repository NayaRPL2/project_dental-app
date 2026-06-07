<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dental App - Onboarding</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .mobile-screen { width: 100%; max-width: 412px; height: 840px; position: relative; overflow: hidden; background-color: #ffffff; }
    </style>
</head>
<body class="bg-gray-900 flex justify-center items-center min-h-screen antialiased">
    <div class="mobile-screen shadow-2xl rounded-[40px] border-[10px] border-gray-800 flex flex-col justify-between">
        <div class="relative h-full w-full bg-cover bg-center flex flex-col justify-end p-6 pb-12 text-white" style="background-image: linear-gradient(to top, rgba(0,0,0,0.85), rgba(0,0,0,0.3)), url('https://images.unsplash.com/photo-1629909613654-28e377c37b09?q=80&w=1000');">
            <div class="mb-10 text-center">
                <h1 class="text-2xl font-bold mb-2">Senyum Sehat, Mulai dari Sini</h1>
                <p class="text-xs opacity-70 px-4">Temukan dokter gigi terbaik dan kelola reservasi Anda tanpa antre.</p>
            </div>
            <div class="space-y-3">
                <a href="/dental/login" class="w-full bg-white text-gray-800 font-semibold py-3 px-4 rounded-full flex items-center justify-center gap-2 shadow-lg text-sm">
                    <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-4 h-4"> Join with Google
                </a>
                <a href="/dental/signup" class="w-full bg-[#0d7c85] hover:bg-[#0a636a] text-white font-semibold py-3 px-4 rounded-full flex items-center justify-center gap-2 text-sm transition">
                    <i class="fa-regular fa-envelope"></i> Join with Email
                </a>
            </div>
            <p class="text-xs text-center mt-6 opacity-70">Already have an account? <a href="/dental/login" class="text-amber-400 font-semibold underline">Sign In</a></p>
        </div>
    </div>
</body>
</html>
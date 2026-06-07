<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dental App - Nearby Dentists</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .mobile-screen { 
            width: 100%; 
            max-width: 412px; 
            height: 840px; 
            position: relative; 
            overflow: hidden; 
            background-color: #f9fafb; 
            display: flex; 
            flex-direction: column; 
            justify-content: space-between; 
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-gray-900 flex justify-center items-center min-h-screen antialiased">

    <div class="mobile-screen shadow-2xl rounded-[40px] border-[10px] border-gray-800">
        
        <div class="flex-1 overflow-y-auto no-scrollbar p-5 pb-24">
            
            <div class="flex items-center gap-3 mt-2 mb-6">
                <a href="/dental/search" class="text-gray-600 hover:text-gray-900">
                    <i class="fa-solid fa-chevron-left text-lg"></i>
                </a>
                <h2 class="text-lg font-bold text-gray-800">Nearby Dentists</h2>
            </div>

            @if($query)
                <p class="text-xs text-gray-500 mb-4">Showing results for: <span class="font-bold text-[#0d7c85]">"{{ $query }}"</span></p>
            @endif

            <div class="flex flex-col gap-4">
                @forelse($dentists as $dentist)
                    <div class="bg-white p-4 rounded-2xl shadow-xs border border-gray-100 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <img src="{{ $dentist['image'] }}" class="w-16 h-16 rounded-xl object-cover shadow-xs">
                            <div>
                                <h4 class="text-sm font-bold text-gray-800 leading-tight">{{ $dentist['name'] }}</h4>
                                <p class="text-[11px] text-gray-400 font-medium mt-0.5">{{ $dentist['specialty'] }}</p>
                                <div class="flex items-center gap-1 text-amber-500 text-[11px] font-bold mt-1">
                                    <i class="fa-solid fa-star"></i>
                                    <span>{{ $dentist['rating'] }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <a href="/dental/book/{{ $dentist['id'] }}" class="bg-[#0d7c85] text-white text-[10px] font-extrabold px-4 py-2 rounded-xl shadow-xs hover:bg-teal-700 transition">
                            Book
                        </a>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-400 text-sm">
                        No doctors found for this service.
                    </div>
                @endforelse
            </div>

        </div>

        <div class="absolute bottom-0 left-0 right-0 max-w-[412px] mx-auto bg-white border-t border-gray-100 px-8 py-5 flex justify-between text-gray-300 rounded-t-[32px] shadow-[0_-4px_12px_rgba(0,0,0,0.03)] z-50">
            <a href="/dental/homepage" class="text-gray-300 hover:text-gray-500 text-xl">
                <i class="fa-solid fa-house"></i>
            </a>
            <a href="/dental/search" class="text-gray-300 hover:text-gray-500 text-xl">
                <i class="fa-solid fa-magnifying-glass"></i>
            </a>
            <a href="/dental/nearby" class="text-[#0d7c85] text-xl">
                <i class="fa-solid fa-calendar-days"></i>
            </a>
            <a href="/dental/onboarding" class="text-gray-300 hover:text-gray-500 text-xl">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
            </a>
        </div>

    </div>

</body>
</html>
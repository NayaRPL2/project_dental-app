<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dental App - Homepage</title>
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
        
        <div class="flex-1 overflow-y-auto no-scrollbar pb-24">
            
            <div class="p-5 bg-white shadow-xs rounded-b-[35px]">
                <div class="flex justify-between items-center mt-2">
                    <div>
                        <h2 class="text-base font-extrabold text-gray-800">Hello, Samantha</h2>
                        <p class="text-[10px] text-gray-400 font-medium">Find the service you want, and treat yourself!</p>
                    </div>
                    <a href="/dental/search" class="w-9 h-9 bg-[#0d7c85] text-white rounded-full flex items-center justify-center shadow-md shadow-teal-100">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </a>
                </div>
                
                <div class="mt-5 bg-[#0d7c85] text-white p-5 rounded-3xl flex justify-between items-center relative overflow-hidden">
                    <div class="max-w-[62%] z-10">
                        <span class="bg-amber-400 text-gray-900 text-[9px] px-2.5 py-1 rounded-md font-extrabold uppercase tracking-wider">Up to 50%</span>
                        <p class="text-sm font-bold mt-3 leading-snug">Scaling & Polishing hemat s/d 50rb!</p>
                        <button class="mt-3 bg-white text-[#0d7c85] text-[9px] font-extrabold px-3 py-1.5 rounded-lg shadow-sm">Get offer now!</button>
                    </div>
                    <img src="https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?q=80&w=200" class="w-20 h-20 object-cover rounded-2xl z-10 shadow-lg">
                </div>
            </div>

            <div class="px-5 pt-6">
    <h3 class="text-sm font-bold text-gray-800 mb-5">What do you want to do?</h3>
    
    <div class="grid grid-cols-4 gap-y-5 gap-x-2 text-center">
        
        <a href="/dental/nearby?query=General Checkup" class="flex flex-col items-center group">
            <div class="w-14 h-14 bg-[#e6f7f8] rounded-full flex items-center justify-center text-[#0d7c85] text-xl shadow-xs group-hover:scale-105 transition duration-200">
                <i class="fa-solid fa-user-doctor text-lg"></i>
            </div>
            <span class="text-[10px] font-bold text-[#0d7c85] mt-2 leading-tight">General Checkup</span>
        </a>

        <a href="/dental/nearby?query=Scaling" class="flex flex-col items-center group">
            <div class="w-14 h-14 bg-[#e6f7f8] rounded-full flex items-center justify-center text-[#0d7c85] text-xl shadow-xs group-hover:scale-105 transition duration-200">
                <i class="fa-solid fa-tooth text-lg"></i>
            </div>
            <span class="text-[10px] font-bold text-[#0d7c85] mt-2 leading-tight">Scaling</span>
        </a>

        <a href="/dental/nearby?query=Extraction" class="flex flex-col items-center group">
            <div class="w-14 h-14 bg-[#e6f7f8] rounded-full flex items-center justify-center text-[#0d7c85] text-xl shadow-xs group-hover:scale-105 transition duration-200">
                <i class="fa-solid fa-briefcase-medical text-lg"></i>
            </div>
            <span class="text-[10px] font-bold text-[#0d7c85] mt-2 leading-tight">Extraction</span>
        </a>

        <a href="/dental/nearby?query=Orthodontics" class="flex flex-col items-center group">
            <div class="w-14 h-14 bg-[#e6f7f8] rounded-full flex items-center justify-center text-[#0d7c85] text-xl shadow-xs group-hover:scale-105 transition duration-200">
                <i class="fa-solid fa-teeth text-lg"></i>
            </div>
            <span class="text-[10px] font-bold text-[#0d7c85] mt-2 leading-tight">Orthodontics</span>
        </a>

        <a href="/dental/nearby?query=Whitening" class="flex flex-col items-center group">
            <div class="w-14 h-14 bg-[#e6f7f8] rounded-full flex items-center justify-center text-[#0d7c85] text-xl shadow-xs group-hover:scale-105 transition duration-200">
                <i class="fa-solid fa-wand-magic-sparkles text-lg"></i>
            </div>
            <span class="text-[10px] font-bold text-[#0d7c85] mt-2 leading-tight">Whitening</span>
        </a>

        <a href="/dental/nearby?query=Prosthodontics" class="flex flex-col items-center group">
            <div class="w-14 h-14 bg-[#e6f7f8] rounded-full flex items-center justify-center text-[#0d7c85] text-xl shadow-xs group-hover:scale-105 transition duration-200">
                <i class="fa-solid fa-teeth-open text-lg"></i>
            </div>
            <span class="text-[10px] font-bold text-[#0d7c85] mt-2 leading-tight">Prosthodontics</span>
        </a>

        <a href="/dental/nearby?query=Pediatric" class="flex flex-col items-center group">
            <div class="w-14 h-14 bg-[#e6f7f8] rounded-full flex items-center justify-center text-[#0d7c85] text-xl shadow-xs group-hover:scale-105 transition duration-200">
                <i class="fa-solid fa-child-reaching text-lg"></i>
            </div>
            <span class="text-[10px] font-bold text-[#0d7c85] mt-2 leading-tight">Pediatric</span>
        </a>

        <a href="/dental/nearby?query=Oral Surgery" class="flex flex-col items-center group">
            <div class="w-14 h-14 bg-[#e6f7f8] rounded-full flex items-center justify-center text-[#0d7c85] text-xl shadow-xs group-hover:scale-105 transition duration-200">
                <i class="fa-solid fa-hospital text-lg"></i>
            </div>
            <span class="text-[10px] font-bold text-[#0d7c85] mt-2 leading-tight">Oral Surgery</span>
        </a>

    </div>
</div>

            <div class="px-5 pt-7">
                <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-4">Favorite Dentist</h3>
                <div class="flex items-center gap-4">
                    
                    <div class="flex flex-col items-center">
                        <div class="w-12 h-12 rounded-full p-[2px] border-2 border-[#0d7c85] shadow-xs">
                            <img src="https://i.pinimg.com/736x/da/92/56/da9256b9faa75478af8c42b02d895e11.jpg" class="w-full h-full rounded-full object-cover">
                        </div>
                        <span class="text-[10px] font-bold text-gray-600 mt-1.5">Dr. Sarah</span>
                    </div>

                    <div class="flex flex-col items-center">
                        <div class="w-12 h-12 rounded-full p-[2px] border-2 border-transparent">
                            <img src="https://i.pinimg.com/736x/34/2c/c7/342cc740feca7cc553c51d1c035e1516.jpg" class="w-full h-full rounded-full object-cover">
                        </div>
                        <span class="text-[10px] font-bold text-gray-600 mt-1.5">Dr. Budi</span>
                    </div>

                    <div class="flex flex-col items-center">
                        <div class="w-12 h-12 rounded-full p-[2px] border-2 border-transparent">
                            <img src="https://i.pinimg.com/736x/50/01/6a/50016a8c9ef67cd3dbf61f9097cbf942.jpg" class="w-full h-full rounded-full object-cover">
                        </div>
                        <span class="text-[10px] font-bold text-gray-600 mt-1.5">Dr. Hendra</span>
                    </div>

                    <div class="flex flex-col items-center">
                        <div class="w-12 h-12 rounded-full p-[2px] border-2 border-transparent">
                            <img src="https://i.pinimg.com/736x/ea/4e/f5/ea4ef592e813ab05f41930ba71e8aa97.jpg" class="w-full h-full rounded-full object-cover">
                        </div>
                        <span class="text-[10px] font-bold text-gray-600 mt-1.5">Dr. Linda</span>
                    </div>

                </div>
            </div>

        </div>

        <div class="absolute bottom-0 left-0 right-0 bg-white border-t border-gray-100 px-8 py-5 flex justify-between text-gray-300 rounded-t-[32px] shadow-[0_-4px_12px_rgba(0,0,0,0.03)] z-20">
            <a href="/dental/homepage" class="text-[#0d7c85] text-xl transition-transform hover:scale-110">
                <i class="fa-solid fa-house"></i>
            </a>
            <a href="/dental/search" class="text-gray-300 hover:text-gray-500 text-xl transition-transform hover:scale-110">
                <i class="fa-solid fa-magnifying-glass"></i>
            </a>
            <a href="/dental/nearby" class="text-gray-300 hover:text-gray-500 text-xl transition-transform hover:scale-110">
                <i class="fa-solid fa-calendar-days"></i>
            </a>
            <a href="/dental/onboarding" class="text-gray-300 hover:text-gray-500 text-xl transition-transform hover:scale-110">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
            </a>
        </div>

    </div>

</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dental App - Filter</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .mobile-screen { width: 100%; max-width: 412px; height: 840px; position: relative; overflow: hidden; background-color: #ffffff; }
    </style>
</head>
<body class="bg-gray-900 flex justify-center items-center min-h-screen antialiased">
    <div class="mobile-screen shadow-2xl rounded-[40px] border-[10px] border-gray-800 flex flex-col justify-between p-5">
        <div class="mt-2">
            <div class="flex justify-between items-center mb-6">
                <a href="/dental/search" class="text-gray-400 text-xs font-bold hover:text-gray-600">Cancel</a>
                <h3 class="font-extrabold text-gray-800 text-sm uppercase tracking-wider">Filter</h3>
                <button class="text-gray-300 text-xs font-bold cursor-not-allowed">Reset</button>
            </div>
            
            <div class="mb-5">
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2">Available on</p>
                <p class="text-xs font-extrabold text-gray-700 mb-3">May, 2026</p>
                <div class="flex justify-between gap-1 text-center">
                    <div class="p-2 w-11 bg-gray-50 rounded-xl"><p class="text-[9px] text-gray-400 font-bold">Wed</p><p class="text-xs font-bold text-gray-700">9</p></div>
                    <div class="p-2 w-11 bg-[#0d7c85] text-white rounded-xl shadow-md"><p class="text-[9px] opacity-80 font-bold">Thu</p><p class="text-xs font-extrabold">10</p></div>
                    <div class="p-2 w-11 bg-gray-50 rounded-xl"><p class="text-[9px] text-gray-400 font-bold">Fri</p><p class="text-xs font-bold text-gray-700">11</p></div>
                    <div class="p-2 w-11 bg-gray-50 rounded-xl"><p class="text-[9px] text-gray-400 font-bold">Sat</p><p class="text-xs font-bold text-gray-700">12</p></div>
                    <div class="p-2 w-11 bg-gray-50 rounded-xl opacity-50"><p class="text-[9px] text-gray-400 font-bold">Sun</p><p class="text-xs font-bold text-gray-700">13</p></div>
                </div>
            </div>

            <div class="mb-6">
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-3">Service</p>
                <div class="flex flex-wrap gap-2">
                    <span class="bg-[#0d7c85] text-white text-xs px-3.5 py-2 rounded-xl font-bold shadow-sm">Scaling</span>
                    <span class="bg-gray-50 border border-gray-100 text-gray-500 text-xs px-3.5 py-2 rounded-xl font-bold">Checkup</span>
                    <span class="bg-gray-50 border border-gray-100 text-gray-500 text-xs px-3.5 py-2 rounded-xl font-bold">Extraction</span>
                </div>
            </div>
        </div>

        <a href="/dental/nearby" class="w-full bg-[#0d7c85] hover:bg-[#0a636a] text-white py-3.5 rounded-xl font-bold text-xs flex justify-center items-center shadow-md transition">Show Result</a>
    </div>
</body>
</html>
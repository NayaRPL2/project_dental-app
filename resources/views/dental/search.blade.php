<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dental App - Search</title>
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
            
            <form id="searchForm" action="/dental/nearby" method="GET" class="flex justify-between items-center gap-3 mt-2">
                <a href="/dental/homepage" class="w-9 h-9 flex items-center justify-center text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-chevron-left text-lg"></i>
                </a>
                
                <div class="flex-1 relative bg-gray-100 rounded-2xl flex items-center px-4 py-2.5 border border-gray-50 focus-within:border-teal-500 focus-within:bg-white transition duration-200">
                    <button type="submit" class="text-gray-400 hover:text-teal-600 mr-2.5">
                        <i class="fa-solid fa-magnifying-glass text-sm"></i>
                    </button>
                    <input 
                        id="searchInput"
                        type="text" 
                        name="query" 
                        autocomplete="off"
                        placeholder="Search dentist or services..." 
                        class="w-full bg-transparent text-sm font-semibold text-gray-700 placeholder-gray-400 outline-hidden"
                        autofocus
                    >
                </div>

                <button type="button" class="w-10 h-10 bg-[#e6f7f8] text-[#0d7c85] rounded-xl flex items-center justify-center transition hover:bg-teal-100">
                    <i class="fa-solid fa-sliders text-sm"></i>
                </button>
            </form>

            <div id="recentsSection" class="mt-8 hidden">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Recents</h3>
                    <button onclick="clearAllHistory()" class="text-[10px] font-bold text-red-400 hover:text-red-600 uppercase tracking-wider bg-transparent border-none cursor-pointer">
                        Clear All
                    </button>
                </div>
                <div id="historyList" class="flex flex-col gap-1"></div>
            </div>

            <div class="mt-8">
                <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-4">Popular Search</h3>
                <div class="flex flex-wrap gap-2.5">
                    <a href="/dental/nearby?query=Scaling" onclick="saveToHistory('Scaling')" class="px-4 py-2 bg-white border border-gray-100 text-xs font-bold text-[#0d7c85] rounded-xl shadow-xs hover:bg-teal-50 transition">
                        Scaling
                    </a>
                    <a href="/dental/nearby?query=Whitening" onclick="saveToHistory('Whitening')" class="px-4 py-2 bg-white border border-gray-100 text-xs font-bold text-[#0d7c85] rounded-xl shadow-xs hover:bg-teal-50 transition">
                        Whitening
                    </a>
                </div>
            </div>

        </div>

        <div class="absolute bottom-0 left-0 right-0 max-w-[412px] mx-auto bg-white border-t border-gray-100 px-8 py-5 flex justify-between text-gray-300 rounded-t-[32px] shadow-[0_-4px_12px_rgba(0,0,0,0.03)] z-50">
            <a href="/dental/homepage" class="text-gray-300 hover:text-gray-500 text-xl transition-transform hover:scale-110">
                <i class="fa-solid fa-house"></i>
            </a>
            <a href="/dental/search" class="text-[#0d7c85] text-xl transition-transform hover:scale-110">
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

    <script>
        const searchForm = document.getElementById('searchForm');
        const searchInput = document.getElementById('searchInput');
        const recentsSection = document.getElementById('recentsSection');
        const historyList = document.getElementById('historyList');

        // 1. Jalankan fungsi render saat halaman dibuka pertama kali
        document.addEventListener('DOMContentLoaded', renderHistory);

        // 2. Event ketika form di-submit (tekan Enter atau klik kaca pembesar)
        searchForm.addEventListener('submit', function(e) {
            const queryValue = searchInput.value.trim();
            if (queryValue) {
                saveToHistory(queryValue);
            }
        });

        // 3. Fungsi menyimpan pencarian ke localStorage
        function saveToHistory(query) {
            let history = JSON.parse(localStorage.getItem('dental_search_history')) || [];
            
            // Hapus kata yang sama jika sebelumnya sudah ada (agar tidak duplikat)
            history = history.filter(item => item.toLowerCase() !== query.toLowerCase());
            
            // Taruh pencarian baru di urutan paling atas
            history.unshift(query);
            
            // Batasi maksimal penyimpanan hanya 5 history terakhir
            if (history.length > 5) history.pop();
            
            localStorage.setItem('dental_search_history', JSON.stringify(history));
        }

        // 4. Fungsi menampilkan data history ke dalam elemen HTML
        function renderHistory() {
            const history = JSON.parse(localStorage.getItem('dental_search_history')) || [];
            
            if (history.length === 0) {
                recentsSection.classList.add('hidden');
                return;
            }
            
            recentsSection.classList.remove('hidden');
            historyList.innerHTML = '';

            history.forEach((item, index) => {
                const row = document.createElement('div');
                row.className = "flex justify-between items-center py-2 border-b border-gray-50 group";
                
                row.innerHTML = `
                    <a href="/dental/nearby?query=${encodeURIComponent(item)}" class="flex items-center gap-3 text-xs font-semibold text-gray-600 hover:text-[#0d7c85] transition flex-1">
                        <i class="fa-solid fa-clock-rotate-left text-gray-300 group-hover:text-[#0d7c85]"></i>
                        <span>${item}</span>
                    </a>
                    <button onclick="deleteHistoryItem(${index})" class="text-gray-400 hover:text-red-500 text-xs p-1 transition">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                `;
                historyList.appendChild(row);
            });
        }

        // 5. Fungsi menghapus salah satu item saja berdasarkan index
        function deleteHistoryItem(index) {
            let history = JSON.parse(localStorage.getItem('dental_search_history')) || [];
            history.splice(index, 1);
            localStorage.setItem('dental_search_history', JSON.stringify(history));
            renderHistory();
        }

        // 6. Fungsi menghapus seluruh riwayat sekaligus (Clear All)
        function clearAllHistory() {
            localStorage.removeItem('dental_search_history');
            renderHistory();
        }
    </script>

</body>
</html>
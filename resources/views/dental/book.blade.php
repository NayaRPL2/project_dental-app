<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dental App - Book Appointment</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .mobile-screen { width: 100%; max-width: 412px; height: 840px; position: relative; overflow: hidden; background-color: #f9fafb; display: flex; flex-direction: column; justify-content: space-between; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
    </style>
</head>
<body class="bg-gray-900 flex justify-center items-center min-h-screen antialiased">

    <div class="mobile-screen shadow-2xl rounded-[40px] border-[10px] border-gray-800">
        <div class="flex-1 overflow-y-auto no-scrollbar p-5 pb-24">
            
            <div class="flex items-center gap-3 mt-2 mb-6">
                <a href="javascript:history.back()" class="text-gray-600 hover:text-gray-900">
                    <i class="fa-solid fa-chevron-left text-lg"></i>
                </a>
                <h2 class="text-lg font-bold text-gray-800">Book Appointment</h2>
            </div>

            <div class="bg-white p-4 rounded-2xl border border-gray-100 flex items-center gap-4 mb-6">
                <img src="{{ $dentist['image'] }}" class="w-14 h-14 rounded-xl object-cover">
                <div>
                    <h4 class="text-sm font-bold text-gray-800">{{ $dentist['name'] }}</h4>
                    <p class="text-xs text-gray-400 font-medium">{{ $dentist['specialty'] }}</p>
                </div>
            </div>

            <form action="/dental/checkout" method="POST" class="space-y-5">
                @csrf
                <input type="hidden" name="doctor_name" value="{{ $dentist['name'] }}">

                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-wider block mb-2">Select Date</label>
                    <input type="date" name="date" required class="w-full bg-white border border-gray-200 rounded-xl p-3 text-sm font-semibold text-gray-700 focus:border-teal-500 outline-hidden">
                </div>

                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-wider block mb-2">Select Time Slot</label>
                    <select name="time" required class="w-full bg-white border border-gray-200 rounded-xl p-3 text-sm font-semibold text-gray-700 focus:border-teal-500 outline-hidden">
                        <option value="09:00 AM">09:00 AM</option>
                        <option value="11:00 AM">11:00 AM</option>
                        <option value="02:00 PM">02:00 PM</option>
                        <option value="04:00 PM">04:00 PM</option>
                    </select>
                </div>

                <div class="bg-white p-4 rounded-2xl border border-gray-100 space-y-2 text-xs font-semibold text-gray-600">
                    <div class="flex justify-between"><span>Consultation Fee</span><span>Rp {{ number_format($dentist['price'], 0, ',', '.') }}</span></div>
                    <div class="flex justify-between"><span>Admin Fee</span><span>Rp 10.000</span></div>
                    <hr class="border-gray-100 my-2">
                    <div class="flex justify-between text-sm font-bold text-gray-800"><span>Total Payment</span><span class="text-[#0d7c85]">Rp {{ number_format($dentist['price'] + 10000, 0, ',', '.') }}</span></div>
                </div>

                <button type="submit" class="w-full bg-[#0d7c85] text-white text-sm font-bold py-3.5 rounded-2xl shadow-md hover:bg-teal-700 transition">
                    Confirm & Checkout
                </button>
            </form>

        </div>
    </div>

</body>
</html>
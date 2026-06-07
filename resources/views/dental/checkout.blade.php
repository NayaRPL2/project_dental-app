<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dental App - Checkout</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .mobile-screen { width: 100%; max-width: 412px; height: 840px; position: relative; overflow: hidden; background-color: #ffffff; }
    </style>
</head>
<body class="bg-gray-900 flex justify-center items-center min-h-screen antialiased">
    <div class="mobile-screen shadow-2xl rounded-[40px] border-[10px] border-gray-800 flex flex-col justify-between p-5">
        <div class="mt-2">
            <div class="flex items-center gap-3 mb-5">
                <a href="/dental/nearby" class="text-gray-400 p-1"><i class="fa-solid fa-chevron-left"></i></a>
                <h3 class="font-extrabold text-gray-800 text-sm uppercase tracking-wider">Booking Checkout</h3>
            </div>
            
            <div class="bg-[#e6f2f3] p-4 rounded-2xl mb-5 text-xs space-y-2.5 text-gray-700 font-medium">
                <div class="flex justify-between"><span>Date:</span><span class="font-bold text-gray-900">May, 26th 2026</span></div>
                <div class="flex justify-between"><span>Start Time:</span><span class="font-bold text-gray-900">10:30 AM</span></div>
                <div class="flex justify-between border-t border-teal-100 pt-2.5"><span>Specialist:</span><span class="font-bold text-gray-900">drg. Sarah Amelia</span></div>
            </div>
            
            <div class="border border-gray-100 rounded-2xl p-4 space-y-2.5 text-xs text-gray-500 font-medium">
                <div class="flex justify-between"><span>Scaling Services</span><span class="font-bold text-gray-800">Rp 150.000</span></div>
                <div class="flex justify-between"><span>Checkup</span><span class="font-bold text-gray-800">Rp 0</span></div>
                <div class="flex justify-between font-extrabold text-gray-800 pt-3 border-t border-dashed border-gray-200 text-sm">
                    <span>Total Payment</span><span class="text-[#0d7c85]">Rp 150.000</span>
                </div>
            </div>
        </div>

        <button onclick="alert('Pembayaran Berhasil! Sampai jumpa di klinik dokter gigi.')" class="w-full bg-[#0d7c85] hover:bg-[#0a636a] text-white py-3.5 rounded-xl font-extrabold text-xs shadow-md transition tracking-wider uppercase">
            Pay Now
        </button>
    </div>
</body>
</html>
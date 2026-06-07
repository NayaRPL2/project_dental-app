<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Success</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .mobile-screen { width: 100%; max-width: 412px; height: 840px; position: relative; overflow: hidden; background-color: #f9fafb; display: flex; flex-direction: column; justify-content: center; align-items: center; p: 20px; }
    </style>
</head>
<body class="bg-gray-900 flex justify-center items-center min-h-screen antialiased">

    <div class="mobile-screen shadow-2xl rounded-[40px] border-[10px] border-gray-800 p-6 text-center">
        
        <div class="w-20 h-20 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center text-4xl shadow-md mb-6 animate-bounce">
            <i class="fa-solid fa-calendar-check"></i>
        </div>

        <h2 class="text-xl font-extrabold text-gray-800">Booking Successful!</h2>
        <p class="text-xs text-gray-400 font-medium mt-1 max-w-[80%]">Your appointment has been successfully scheduled.</p>

        <div class="w-full bg-white border border-gray-100 rounded-2xl p-4 my-6 text-left space-y-3 text-xs font-semibold text-gray-600">
            <div><span class="text-gray-400 block font-normal">Doctor</span><p class="text-gray-800 font-bold text-sm">{{ $doctor }}</p></div>
            <div class="grid grid-cols-2 gap-2">
                <div><span class="text-gray-400 block font-normal">Date</span><p class="text-gray-800 font-bold">{{ $date }}</p></div>
                <div><span class="text-gray-400 block font-normal">Time Slot</span><p class="text-gray-800 font-bold">{{ $time }}</p></div>
            </div>
        </div>

        <a href="/dental/homepage" class="w-full bg-[#0d7c85] text-white text-sm font-bold py-3.5 rounded-2xl shadow-md hover:bg-teal-700 transition">
            Back to Homepage
        </a>

    </div>

</body>
</html>
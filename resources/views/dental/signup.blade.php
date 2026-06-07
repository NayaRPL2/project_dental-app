<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dental App - Sign Up</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .mobile-screen { width: 100%; max-width: 412px; height: 840px; position: relative; overflow: hidden; background-color: #ffffff; }
    </style>
</head>
<body class="bg-gray-900 flex justify-center items-center min-h-screen antialiased">
    <div class="mobile-screen shadow-2xl rounded-[40px] border-[10px] border-gray-800 flex flex-col justify-between p-6 bg-white">
        <div class="mt-4">
            <h1 class="text-2xl font-bold text-gray-800">Create an account,</h1>
            <p class="text-xs text-gray-400 mt-1">Please type full information below and we can create your account.</p>
            
            <form class="mt-6 space-y-4" onsubmit="event.preventDefault();">
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400"><i class="fa-regular fa-user text-xs"></i></span>
                    <input type="text" class="w-full pl-9 pr-4 py-3 bg-gray-50 border border-gray-100 rounded-xl text-xs font-medium text-gray-700" placeholder="Name">
                </div>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400"><i class="fa-regular fa-envelope text-xs"></i></span>
                    <input type="email" class="w-full pl-9 pr-4 py-3 bg-gray-50 border border-gray-100 rounded-xl text-xs font-medium text-gray-700" placeholder="Email, address">
                </div>
                <div class="relative flex gap-2">
                    <div class="relative w-24">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3"><img src="https://flagcdn.com/w20/id.png" class="w-4"></span>
                        <input type="text" value="+62" class="w-full pl-9 pr-2 py-3 bg-gray-50 border border-gray-100 rounded-xl text-xs font-bold text-gray-700" readonly>
                    </div>
                    <input type="tel" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl text-xs font-medium text-gray-700" placeholder="Mobile number">
                </div>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400"><i class="fa-solid fa-lock text-xs"></i></span>
                    <input type="password" class="w-full pl-9 pr-4 py-3 bg-gray-50 border border-gray-100 rounded-xl text-xs font-medium text-gray-700" placeholder="Password">
                </div>
            </form>
            <p class="text-[10px] text-gray-400 mt-4 leading-relaxed">By signing up, you agree to our <span class="text-[#0d7c85] font-semibold">Terms of use</span> and <span class="text-[#0d7c85] font-semibold">Privacy notice</span>.</p>
        </div>

        <div class="mb-4 space-y-3">
            <a href="/dental/homepage" class="w-full bg-[#0d7c85] hover:bg-[#0a636a] text-white font-bold py-3.5 rounded-xl text-xs flex justify-center items-center shadow-md transition">Join Now</a>
            
            <div class="relative flex py-1 items-center">
                <div class="flex-grow border-t border-gray-200"></div>
                <span class="flex-shrink mx-3 text-gray-400 text-[10px] uppercase font-bold">or</span>
                <div class="flex-grow border-t border-gray-200"></div>
            </div>

            <a href="/dental/homepage" class="w-full bg-white border border-gray-200 text-gray-700 font-semibold py-3 rounded-xl text-xs flex justify-center items-center gap-2 shadow-sm">
                <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-4 h-4"> Join with Google
            </a>

            <p class="text-[11px] text-center text-gray-400">Already have an account? <a href="/dental/login" class="text-[#0d7c85] font-bold hover:underline">Sign In</a></p>
        </div>
    </div>
</body>
</html>
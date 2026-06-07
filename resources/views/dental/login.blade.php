<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dental App - Login</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .mobile-screen { width: 100%; max-width: 412px; height: 840px; position: relative; overflow: hidden; background-color: #ffffff; }
    </style>
</head>
<body class="bg-gray-900 flex justify-center items-center min-h-screen antialiased">
    <div class="mobile-screen shadow-2xl rounded-[40px] border-[10px] border-gray-800 flex flex-col justify-between p-6 bg-white">
        
        <div class="mt-8">
            <h1 class="text-2xl font-bold text-gray-800">Welcome back,</h1>
            <p class="text-xs text-gray-400 mt-1">Glad to meet you again, please login to use the app.</p>
            
            <form action="/dental/login" method="POST" class="mt-8 space-y-4">
                @csrf

                <div>
                    <label class="block text-[11px] font-bold text-gray-400 mb-1 uppercase tracking-wider">Email</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400"><i class="fa-regular fa-envelope text-xs"></i></span>
                        <input type="email" name="email" value="Samantha@email.com" class="w-full pl-9 pr-4 py-3 bg-gray-50 border border-gray-100 rounded-xl text-xs font-semibold text-gray-700 focus:outline-none focus:border-[#0d7c85]">
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-400 mb-1 uppercase tracking-wider">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400"><i class="fa-solid fa-lock text-xs"></i></span>
                        <input type="password" name="password" value="••••••••••••" class="w-full pl-9 pr-10 py-3 bg-gray-50 border border-gray-100 rounded-xl text-xs font-semibold text-gray-700 focus:outline-none focus:border-[#0d7c85]">
                    </div>
                    <div class="text-right mt-1">
                        <a href="#" class="text-[10px] text-gray-400 font-medium hover:underline">Forgot password?</a>
                    </div>
                </div>

                <div class="pt-4 space-y-4">
                    <button type="submit" class="w-full bg-[#0d7c85] hover:bg-[#0a636a] text-white font-bold py-3.5 rounded-xl text-xs flex justify-center items-center shadow-md transition cursor-pointer">
                        Sign In
                    </button>
                    
                    <div class="relative flex py-2 items-center">
                        <div class="flex-grow border-t border-gray-200"></div>
                        <span class="flex-shrink mx-3 text-gray-400 text-[10px] uppercase font-bold">or</span>
                        <div class="flex-grow border-t border-gray-200"></div>
                    </div>

                    <a href="/dental/homepage" class="w-full bg-white border border-gray-200 text-gray-700 font-semibold py-3 rounded-xl text-xs flex justify-center items-center gap-2 shadow-sm">
                        <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-4 h-4"> Sign In with Google
                    </a>

                    <p class="text-[11px] text-center text-gray-400">Don't have an account? <a href="/dental/signup" class="text-[#0d7c85] font-bold hover:underline">Join Now</a></p>
                </div>
            </form>
        </div>

    </div>
</body>
</html>
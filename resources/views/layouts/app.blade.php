<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dental App</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Mengunci tampilan agar berbentuk screen HP */
        .mobile-screen {
            width: 100%;
            max-width: 412px;
            height: 892px;
            position: relative;
            overflow: hidden;
            background-color: #ffffff;
        }
        /* Sembunyikan scrollbar bawaan browser di dalam mockup mobile */
        .scrollbar-none::-webkit-scrollbar {
            display: none;
        }
        .scrollbar-none {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body class="bg-gray-900 flex justify-center items-center min-h-screen antialiased">

    <div class="mobile-screen shadow-2xl rounded-[40px] border-[10px] border-gray-800 my-5 flex flex-col justify-between">
        @yield('content')
    </div>

</body>
</html>
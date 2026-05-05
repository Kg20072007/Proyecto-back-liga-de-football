<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel - Mi Proyecto ADSO</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script src="https://cdn.tailwindcss.com"></script>
        @endif
    </head>
    <body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col">
        <header class="w-full lg:max-w-4xl max-w-[290px] text-sm mb-6 flex justify-end">
            <nav class="flex items-center gap-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm transition">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm transition">
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border border-[#19140035] dark:border-[#3E3E3A] rounded-sm transition">
                                Register
                            </a>
                        @endif
                    @endauth
                @endif
            </nav>
        </header>

        <main class="flex items-center justify-center w-full max-w-2xl flex-col">
            <div class="flex flex-col items-center gap-6">
                <!-- Logo o Icono -->
                <div class="h-16 w-16 bg-[#FF2D20] rounded-full flex items-center justify-center shadow-lg">
                   <svg class="h-10 w-10 text-white" viewBox="0 0 62 65" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.952 15.764L25.104 5.215a9.387 9.387 0 019.792 0L54.048 15.764a9.303 9.303 0 014.704 8.083v21.153a9.303 9.303 0 01-4.704 8.084L34.896 63.633a9.387 9.387 0 01-9.792 0L5.952 53.084A9.303 9.303 0 011.248 45V23.847a9.303 9.303 0 014.704-8.083z" fill="currentColor"/></svg>
                </div>

                <div class="text-center">
                    <h1 class="text-3xl font-bold dark:text-white">Bienvenido a Laravel</h1>
                    <p class="mt-4 text-gray-600 dark:text-gray-400">
                        Estás visualizando la página de inicio de tu aplicación. 
                        ¡Es hora de empezar a construir algo increíble!
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-10">
                    <div class="p-6 bg-white dark:bg-[#161615] border border-[#19140015] dark:border-[#3E3E3A] rounded-lg shadow-sm">
                        <h2 class="font-semibold text-lg dark:text-white">Documentación</h2>
                        <p class="text-sm text-gray-500 mt-2">Laravel tiene una documentación increíble que cubre todos los aspectos del framework.</p>
                    </div>

                    <div class="p-6 bg-white dark:bg-[#161615] border border-[#19140015] dark:border-[#3E3E3A] rounded-lg shadow-sm">
                        <h2 class="font-semibold text-lg dark:text-white">Vite + React</h2>
                        <p class="text-sm text-gray-500 mt-2">Configura tus componentes de React para crear interfaces dinámicas y modernas.</p>
                    </div>
                </div>
            </div>
        </main>

        <footer class="mt-16 text-sm text-gray-500">
            Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})
        </footer>
    </body>
</html>
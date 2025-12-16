{{-- resources/views/welcome.blade.php --}}

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bienvenido | Proyecto</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased font-sans">
    <div class="relative flex items-center justify-center min-h-screen bg-gray-50 dark:bg-gray-900 py-12 sm:pt-0">
        <div class="max-w-xl mx-auto px-6 lg:px-8 text-center bg-white dark:bg-gray-800 p-10 rounded-xl shadow-2xl transition duration-500 ease-in-out transform hover:scale-105">
            
            {{-- Logo o Nombre de la App (Opcional) --}}
            <div class="mb-6">
                {{-- Si tuvieras un logo, lo pondrías aquí --}}
                <svg class="mx-auto h-12 w-12 text-indigo-600" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    {{-- Icono simple de una casa o un cohete para representar el proyecto --}}
                    <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                </svg>
            </div>

            <h1 class="text-4xl font-extrabold text-gray-900 dark:text-white mb-4">
                ¡Bienvenido/a a Proyecto!
            </h1>
            <p class="text-lg text-gray-600 dark:text-gray-300 mb-8">
                Esta es la página principal. Inicia sesión para acceder a tu área de usuario y las funcionalidades personalizadas.
            </p>

            @if (Route::has('login'))
                <div class="mt-6 flex justify-center space-x-4">
                    @auth
                        {{-- Si el usuario está autenticado --}}
                        <a href="{{ url('/dashboard') }}" 
                           class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
                            Ir a Dashboard
                        </a>
                        
                    @else
                        {{-- Si el usuario no está autenticado --}}
                        
                        <a href="{{ route('login') }}" 
                           class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
                            Iniciar Sesión
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" 
                               class="inline-flex items-center px-6 py-3 border border-gray-300 text-base font-medium rounded-md shadow-sm text-gray-700 bg-white hover:bg-gray-50 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600 transition duration-150 ease-in-out">
                                Registrarse
                            </a>
                        @endif
                        
                    @endauth
                </div>
            @endif
            
            <div class="mt-8 text-sm text-gray-400">
                Creado con Laravel y Tailwind CSS.
            </div>
            
        </div>
    </div>
</body>
</html>
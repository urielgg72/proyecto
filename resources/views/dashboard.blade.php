{{-- resources/views/dashboard.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-3xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Panel de Control Principal') }}
            </h2>
            <span class="text-sm text-gray-500 dark:text-gray-400">
                Último acceso: {{ now()->format('d M, Y H:i') }}
            </span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <div class="bg-indigo-600 dark:bg-indigo-700 overflow-hidden shadow-xl sm:rounded-xl p-8 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-3xl font-extrabold mb-2">
                            ¡Bienvenido/a de vuelta, {{ Auth::user()->name }}!
                        </h3>
                        <p class="text-indigo-200 dark:text-indigo-300">
                            Tu espacio personalizado está listo. Explora las secciones y gestiona tu información.
                        </p>
                    </div>
                    {{-- Icono de bienvenida --}}
                    <svg class="w-12 h-12 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                {{-- Tarjeta 1: Ejemplo de Métrica --}}
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg rounded-xl p-6 border-l-4 border-blue-500 hover:shadow-xl transition duration-300">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Notificaciones Pendientes</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">4</p>
                    <a href="#" class="text-xs text-blue-500 hover:text-blue-700 mt-2 block">Ver notificaciones</a>
                </div>
                
                {{-- Tarjeta 2: Ejemplo de Métrica --}}
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg rounded-xl p-6 border-l-4 border-green-500 hover:shadow-xl transition duration-300">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Última Actualización</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ now()->subDays(2)->diffForHumans() }}</p>
                    <p class="text-xs text-green-500 mt-2 block">Sistema en línea</p>
                </div>

                {{-- Tarjeta 3: Ejemplo de Métrica --}}
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg rounded-xl p-6 border-l-4 border-yellow-500 hover:shadow-xl transition duration-300">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Elementos en la Lista</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">18</p>
                    <a href="#" class="text-xs text-yellow-600 hover:text-yellow-700 mt-2 block">Gestionar elementos</a>
                </div>

            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg sm:rounded-xl">
                <div class="p-6 text-gray-900 dark:text-gray-200">
                    <h4 class="text-xl font-semibold border-b pb-2 mb-4 border-gray-100 dark:border-gray-700">
                        Sección de Contenido
                    </h4>
                    <p class="text-gray-700 dark:text-gray-300">
                        Aquí puedes integrar tablas, gráficos o listas de tareas. Usa este espacio para las funcionalidades clave de tu aplicación.
                    </p>
                    <ul class="mt-4 list-disc list-inside space-y-2 text-gray-600 dark:text-gray-400">
                        <li><a href="#" class="text-indigo-500 hover:underline">Configuración de Perfil</a></li>
                        <li><a href="#" class="text-indigo-500 hover:underline">Historial de Actividad</a></li>
                        <li><a href="#" class="text-indigo-500 hover:underline">Soporte Técnico</a></li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
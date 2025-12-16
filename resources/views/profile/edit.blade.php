<x-app-layout>
    <x-slot name="header">
        {{-- Encabezado más grande y enfocado --}}
        <div class="border-b border-gray-200 dark:border-gray-700 pb-3">
            <h2 class="font-extrabold text-3xl text-gray-900 dark:text-gray-100 leading-tight">
                {{ __('Configuración de Perfil') }}
            </h2>
            <p class="text-md text-gray-500 dark:text-gray-400 mt-1">
                Gestiona la información de tu cuenta, tu contraseña y las preferencias de privacidad.
            </p>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <div class="p-6 sm:p-10 bg-white dark:bg-gray-800 shadow-xl rounded-xl border border-gray-100 dark:border-gray-700 transition duration-300 hover:shadow-2xl">
                <div class="max-w-xl mx-auto">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-6 sm:p-10 bg-white dark:bg-gray-800 shadow-xl rounded-xl border border-gray-100 dark:border-gray-700 transition duration-300 hover:shadow-2xl">
                <div class="max-w-xl mx-auto">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            {{-- Usamos un color de fondo para alertar sobre la acción peligrosa --}}
            <div class="p-6 sm:p-10 bg-red-50 dark:bg-red-900/50 shadow-xl rounded-xl border border-red-200 dark:border-red-700 transition duration-300 hover:shadow-2xl">
                <div class="max-w-xl mx-auto">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
            
        </div>
    </div>
</x-app-layout>
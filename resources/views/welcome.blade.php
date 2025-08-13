<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight p-4">
            {{ __('Home') }}
        </h2>
    </x-slot>
    <div>
        <div class="max-w-7xl mx-auto">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <h1>Hello World</h1>
            </div>  
        </div>
    </div>
</x-app-layout>
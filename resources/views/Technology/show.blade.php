<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight p-4">
                {{ __('Technology') }}
            </h2>
            @if (Auth::user())
                <div class="p-6 flex justify-end gap-2">
                    <a href="{{ route('technologies.edit', $technology->id) }}" class="text-blue-500"><x-secondary-button>Edit</x-secondary-button></a>
                    <x-danger-button onclick="showDeleteModal({{ $technology->id }}, 'technologies')">Delete</x-danger-button>
                </div>
                @endif
    </x-slot>
    <div>
        <div class="max-w-7xl mx-auto">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h1>Name: {{ $technology->name }}</h1>
                </div>
                <div class="p-6 text-gray-900 dark:text-gray-100 h-[calc(100vh-150px)] overflow-y-auto">
                    Color: {{ $technology->color }}
                </div>
            </div>
        </div>
    </div>
    <x-modal-delete />
</x-app-layout>
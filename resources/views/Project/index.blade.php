<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight p-4">
            {{ __('Projects') }}
        </h2>
    </x-slot>

    <div>
        <div class="max-w-7xl mx-auto mb-5">
            <div class="bg-white dark:bg-gray-800 overflow-x-auto shadow-sm sm:rounded-lg">
                <div class="text-gray-900 dark:text-gray-100 h-[calc(100vh-150px)] overflow-y-auto">
                   @foreach ($projects as $project)
                        <x-projectcard :project="$project" />
                   @endforeach
                </div>
            </div>
        </div>
        
        
    </div>

    

</x-app-layout>
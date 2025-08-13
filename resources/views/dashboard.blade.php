<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight p-4">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div>
        <div class="max-w-7xl mx-auto ">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg h-[calc(100vh-150px)] overflow-y-auto">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex justify-between mb-4">
                            <h1 class="text-2xl font-bold">Projects</h1>
                            <a href="{{ route('projects.create') }}">
                                <x-primary-button>
                                    {{ __('Create Project') }}
                                </x-primary-button>
                            </a>
                        </div>
                        <div class="w-full h-full bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="text-gray-900 dark:text-gray-100">
                                @foreach ($projects as $project)
                                    <div class="flex justify-between mb-4">
                                        <div class="flex gap-2">
                                            {{-- @if(!is_null($project->type)) <span class="text-yellow-500 border border-yellow-300 dark:border-yellow-500 rounded-md px-2 py-1">{{$project->type->name}}</span>@endif --}}
                                            <a href="{{ route('projects.show', $project->id) }}">{{ $project->title }}</a>
                                        </div>
                                        <div class="flex gap-2">
                                        <a href="{{ route('projects.edit', $project->id) }}">
                                            <x-primary-button>
                                                {{ __('Edit') }}
                                            </x-primary-button>
                                        </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <hr class="my-4 border-gray-300 dark:border-gray-700">
                        <div class="flex justify-between mb-4">
                            <h1 class="text-2xl font-bold">Types</h1>
                            <a href="{{ route('types.create') }}">
                                <x-primary-button>
                                    {{ __('Create Type') }}
                                </x-primary-button>
                            </a>
                        </div>
                        <div class="w-full h-full bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="text-gray-900 dark:text-gray-100">
                                @foreach ($types as $type)
                                    <div class="flex justify-between mb-4">
                                        <div class="flex gap-2">
                                            <a href="{{ route('types.show', $type->id) }}">{{ $type->name }}</a>
                                            <span>{{ $type->description }}</span>
                                        </div>
                                        <div class="flex gap-2">
                                        <a href="{{ route('types.edit', $type->id) }}">
                                            <x-primary-button>
                                                {{ __('Edit') }}
                                            </x-primary-button>
                                        </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <hr class="my-4 border-gray-300 dark:border-gray-700">
                        <div class="flex justify-between mb-4">
                            <h1 class="text-2xl font-bold">Technologies</h1>
                            <a href="{{ route('technologies.create') }}">
                                <x-primary-button>
                                    {{ __('Create Technology') }}
                                </x-primary-button>
                            </a>
                        </div>
                        <div class="w-full h-full bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="text-gray-900 dark:text-gray-100 flex flex-wrap gap-2">
                                @foreach ($technologies as $technology)
                                    <div class="flex justify-center mb-4">
                                        <div class="flex gap-2 border border-gray-300 dark:border-gray-500 rounded-md px-2 py-1" style="background-color: {{ $technology->color }}">
                                            <a href="{{ route('technologies.show', $technology->id) }}">{{ $technology->name }}</a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

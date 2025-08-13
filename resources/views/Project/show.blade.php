<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight p-4">
            {{ $project->title }}
        </h2>
        @if (Auth::user() && Auth::user()->name == 'Thomas')
            <div class="p-6 flex justify-end gap-2">
                <a href="{{ route('projects.edit', $project->id) }}" class="text-blue-500"><x-secondary-button>Edit</x-secondary-button></a>
                <x-danger-button onclick="showDeleteModal({{ $project->id }},'projects')">Delete</x-danger-button>
            </div>
            @endif
    </x-slot>
    <div>
        <div class="max-w-7xl mx-auto mb-4">
            <div class="text-gray-900 dark:text-gray-100">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h1>{{ is_null($project->type) ? '' : $project->type->name }}</h1>
                </div>
                <div class="p-6 text-gray-900 dark:text-gray-100 ">
                    {{ $project->description }}
                </div>
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h1>Technologies</h1>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($project->technologies as $technology)
                            <div class="flex justify-center mb-4">
                                <div class="flex gap-2 border border-gray-300 dark:border-gray-500 rounded-md px-2 py-1" style="background-color: {{ $technology->color }}">
                                    {{ $technology->name }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="max-w-7xl mx-auto   ">
            <div class="p-6 text-gray-900 dark:text-gray-100 flex justify-between items-center">
                 <h1>Comments</h1>
                 @if (Auth::user())
                 <a href="{{ route('comments.create', ['project' => $project->id]) }}" class="text-blue-500"><x-secondary-button>Create Comment</x-secondary-button></a>
                 @endif
            </div>
            <div class="bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 h-[300px] overflow-y-auto">
                @foreach ($comments as $comment)
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex justify-between items-center">
                            <h1>{{ $comment->user->name }} - {{ $comment->rating }} <span class="text-gray-500 dark:text-gray-400">({{ $comment->created_at->format('d/m/Y') }})</span></h1>
                            @if (Auth::user() && Auth::user()->id == $comment->user_id)
                            <div class="flex gap-2">
                                <x-danger-button onclick="showDeleteModal({{ $comment->id }},'comments')">Delete</x-danger-button>
                            </div>
                            @endif
                        </div>
                        <p>{{ $comment->comment }}</p>
                    </div>
                @endforeach
            </div>
        </div>

<x-modal-delete />
</x-app-layout>
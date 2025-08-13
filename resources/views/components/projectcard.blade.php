<div>
    <div class="w-full h-full bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
        <div class="flex justify-between">
            <div class="p-6 text-gray-900 dark:text-gray-100 font-bold">
                <h1>{{ $project->title }}</h1>
            </div>
            <div class="p-6 flex justify-end gap-2">
                @if(!is_null($project->type))<span class="text-yellow-500 border border-yellow-300 dark:border-yellow-500 rounded-md px-2 py-1">{{ $project->type->name}}</span>@endif
            </div>
        </div>
        <div class="w-full h-full bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">
                <h1>{{ $project->short_description }}</h1>
            </div>
        </div>
        <div class="p-6 flex justify-between gap-2">
            <div class="flex flex-wrap gap-2">
                @foreach ($project->technologies as $technology)
                    <span class="text-white dark:text-white rounded-md px-2 py-1" style="background-color: {{ $technology->color }}">{{ $technology->name }}</span>
                @endforeach
            </div>
            <a href="{{ route('projects.show', $project->id) }}" class="text-blue-500">Details</a>
        </div>
    </div>
</div>
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Edit Task') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="mb-4 text-sm text-gray-600">
                {{ __('Project:') }} <span class="font-semibold text-gray-900">{{ $project->title }}</span>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('projects.tasks.update', [$project, $task]) }}">
                    @method('PUT')
                    @include('tasks._form', [
                        'buttonText' => __('Save Task'),
                        'cancelUrl' => route('projects.show', $project),
                    ])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

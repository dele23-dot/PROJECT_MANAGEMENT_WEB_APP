<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Edit Project') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('projects.update', $project) }}">
                    @method('PUT')
                    @include('projects._form', [
                        'buttonText' => __('Save Project'),
                        'cancelUrl' => route('projects.show', $project),
                    ])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

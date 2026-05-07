<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black dark:text-black leading-tight">
            {{ __('Edit Workout') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('workouts.update', $workout) }}" class="space-y-6">
                        @csrf
                        @method('PATCH')

                        <div>
                            <x-input-label for="workout_date" :value="__('Date')" />
                            <x-text-input id="workout_date" name="workout_date" type="date" class="mt-1 block w-full" :value="old('workout_date', $workout->workout_date)" required autofocus />
                            <x-input-error class="mt-2" :messages="$errors->get('workout_date')" />
                        </div>

                        <div>
                            <x-input-label for="exercise_type" :value="__('Exercise Type')" />
                            <x-text-input id="exercise_type" name="exercise_type" type="text" class="mt-1 block w-full" :value="old('exercise_type', $workout->exercise_type)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('exercise_type')" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="duration" :value="__('Duration (minutes)')" />
                                <x-text-input id="duration" name="duration" type="number" class="mt-1 block w-full" :value="old('duration', $workout->duration)" required min="1" />
                                <x-input-error class="mt-2" :messages="$errors->get('duration')" />
                            </div>

                            <div>
                                <x-input-label for="calories_burned" :value="__('Calories Burned')" />
                                <x-text-input id="calories_burned" name="calories_burned" type="number" class="mt-1 block w-full" :value="old('calories_burned', $workout->calories_burned)" required min="0" />
                                <x-input-error class="mt-2" :messages="$errors->get('calories_burned')" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="notes" :value="__('Notes')" />
                            <textarea id="notes" name="notes" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-black focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" rows="3">{{ old('notes', $workout->notes) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('notes')" />
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>{{ __('Update Workout') }}</x-primary-button>
                            <a href="{{ route('workouts.index') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:underline">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

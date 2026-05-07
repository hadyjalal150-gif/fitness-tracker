<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm font-medium text-gray-500 dark:text-white">Total Workouts</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ $totalWorkouts }}</div>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm font-medium text-gray-500 dark:text-white">Total Calories Burned</div>
                    <div class="mt-2 text-3xl font-bold text-white">{{ number_format($totalCalories) }} kcal</div>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm font-medium text-gray-500 dark:text-white">Total Duration</div>
                    <div class="mt-2 text-3xl font-bold text-white">{{ number_format($totalDuration) }} min</div>
                </div>
            </div>

            <!-- Charts & Recent Workouts -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Calories Chart -->
                <div class="bg-white dark:bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-4 text-gray-900 dark:text-gray-100">Calories Burned (Last 7 Days)</h3>
                    <canvas id="caloriesChart"></canvas>
                </div>

                <!-- Recent Workouts -->
                <div class="bg-white dark:bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Recent Workouts</h3>
                        <a href="{{ route('workouts.index') }}" class="text-sm text-indigo-600 hover:underline">View All</a>
                    </div>
                    
                    @if($recentWorkouts->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left">
                                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-white dark:text-gray-400">
                                    <tr>
                                        <th class="px-6 py-3">Date</th>
                                        <th class="px-6 py-3">Type</th>
                                        <th class="px-6 py-3">Calories</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentWorkouts as $workout)
                                        <tr class="bg-white border-b dark:bg-white dark:border-gray-700">
                                            <td class="px-6 py-4">{{ $workout->workout_date }}</td>
                                            <td class="px-6 py-4">{{ $workout->exercise_type }}</td>
                                            <td class="px-6 py-4 text-orange-600 font-semibold">{{ $workout->calories_burned }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-500">No workouts recorded yet. <a href="{{ route('workouts.create') }}" class="text-indigo-600 hover:underline">Start tracking!</a></p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('caloriesChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartLabels) !!},
                datasets: [{
                    label: 'Calories Burned',
                    data: {!! json_encode($chartValues) !!},
                    backgroundColor: 'rgba(249, 115, 22, 0.6)',
                    borderColor: 'rgb(249, 115, 22)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
    @endpush
</x-app-layout>

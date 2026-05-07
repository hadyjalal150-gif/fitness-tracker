<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-black dark:text-black leading-tight">
                {{ __('Workout History') }}
            </h2>
            <a href="{{ route('workouts.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                + Add Workout
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if (session('success'))
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table id="workoutsTable" class="w-full text-sm text-left">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-white">
                                <tr>
                                    <th class="px-6 py-3">Date</th>
                                    <th class="px-6 py-3">Exercise Type</th>
                                    <th class="px-6 py-3">Duration (min)</th>
                                    <th class="px-6 py-3">Calories</th>
                                    <th class="px-6 py-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($workouts as $workout)
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                        <td class="px-6 py-4 font-medium">{{ $workout->workout_date }}</td>
                                        <td class="px-6 py-4">{{ $workout->exercise_type }}</td>
                                        <td class="px-6 py-4">{{ $workout->duration }}</td>
                                        <td class="px-6 py-4">{{ $workout->calories_burned }}</td>
                                        <td class="px-6 py-4 flex space-x-2">
                                            <a href="{{ route('workouts.show', $workout) }}" class="text-blue-600 hover:text-blue-900 dark:text-blue-400">View</a>
                                            <a href="{{ route('workouts.edit', $workout) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400">Edit</a>
                                            <form action="{{ route('workouts.destroy', $workout) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 dark:text-red-400">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
        <style>
            .dataTables_wrapper .dataTables_length select, .dataTables_wrapper .dataTables_filter input {
                color: #4a5568;
                padding-left: 1rem;
                padding-right: 2rem;
                padding-top: .5rem;
                padding-bottom: .5rem;
                line-height: 1.25;
                border-width: 1px;
                border-radius: .375rem;
            }
            .dt-buttons .dt-button {
                background: #4f46e5 !important;
                color: white !important;
                border: none !important;
                border-radius: 0.375rem !important;
                padding: 0.5rem 1rem !important;
                font-size: 0.75rem !important;
                text-transform: uppercase !important;
                letter-spacing: 0.05em !important;
                font-weight: 600 !important;
            }
            .dark .dataTables_wrapper .dataTables_length, 
            .dark .dataTables_wrapper .dataTables_filter, 
            .dark .dataTables_wrapper .dataTables_info, 
            .dark .dataTables_wrapper .dataTables_processing, 
            .dark .dataTables_wrapper .dataTables_paginate {
                color: #e2e8f0;
            }
            .dark .dataTables_wrapper .dataTables_paginate .paginate_button {
                color: #e2e8f0 !important;
            }
        </style>
    @endpush

    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
        <script>
            $(document).ready(function() {
                $('#workoutsTable').DataTable({
                    responsive: true,
                    order: [[0, 'desc']],
                    dom: 'Bfrtip',
                    buttons: [
                        'copyHtml5',
                        'excelHtml5',
                        'csvHtml5',
                        'pdfHtml5'
                    ]
                });
            });
        </script>
    @endpush
</x-app-layout>

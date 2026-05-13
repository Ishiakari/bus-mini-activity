<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Schedule New Trip') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-8">
                <form action="{{ route('trips.store') }}" method="POST">
                    @csrf
                    
                    <!-- Bus Dropdown -->
                    <div class="mb-6">
                        <label for="bus_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Assign Bus</label>
                        <select name="bus_id" id="bus_id" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Select a Bus</option>
                            @foreach($buses as $bus)
                                <option value="{{ $bus->id }}">{{ $bus->bus_number }} ({{ $bus->plate_number }})</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Route Dropdown -->
                    <div class="mb-6">
                        <label for="route_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Assign Route</label>
                        <select name="route_id" id="route_id" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Select a Route</option>
                            @foreach($routes as $route)
                                <option value="{{ $route->id }}">{{ $route->route_name }} - ${{ $route->fare }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Departure Date & Time -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Departure Schedule</label>
                        <div class="grid grid-cols-3 gap-4">
                            <!-- Date Picker -->
                            <input type="date" name="departure_date" value="{{ date('Y-m-d') }}" class="rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            
                            <!-- Hour Dropdown -->
                            <select name="departure_hour" class="rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @for($i = 1; $i <= 12; $i++)
                                    <option value="{{ sprintf('%02d', $i) }}">{{ $i }}</option>
                                @endfor
                            </select>

                            <!-- Minute & AM/PM Dropdown -->
                            <select name="departure_period" class="rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="AM">AM</option>
                                <option value="PM">PM</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex items-center justify-end">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-md shadow-md transition duration-150">
                            Create Trip
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

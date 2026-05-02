<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 space-y-6">
                    <p class="text-lg font-medium">{{ __('Welcome back, :name!', ['name' => auth()->user()->name]) }}</p>

                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <a href="{{ route('profile.edit') }}" class="block p-6 bg-gray-50 rounded-lg border border-gray-200 hover:bg-gray-100">
                            <h3 class="font-semibold">Profile</h3>
                            <p class="text-sm text-gray-600">Update account details and settings.</p>
                        </a>

                        <a href="{{ route('booking.create') }}" class="block p-6 bg-gray-50 rounded-lg border border-gray-200 hover:bg-gray-100">
                            <h3 class="font-semibold">Book a trip</h3>
                            <p class="text-sm text-gray-600">Create a new booking for a boat schedule.</p>
                        </a>

                        <a href="{{ route('weather') }}" class="block p-6 bg-gray-50 rounded-lg border border-gray-200 hover:bg-gray-100">
                            <h3 class="font-semibold">Weather</h3>
                            <p class="text-sm text-gray-600">See the current weather for Leyte.</p>
                        </a>
                    </div>

                    @if(auth()->user()->role === 'admin')
                        <div class="pt-6 border-t border-gray-200">
                            <h3 class="text-base font-semibold">Admin features</h3>
                            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 mt-4">
                                <a href="{{ route('admin.bookings') }}" class="block p-6 bg-yellow-50 rounded-lg border border-yellow-200 hover:bg-yellow-100">
                                    <h3 class="font-semibold">Manage bookings</h3>
                                    <p class="text-sm text-gray-600">View and remove bookings made by users.</p>
                                </a>

                                <a href="{{ route('admin.boats') }}" class="block p-6 bg-yellow-50 rounded-lg border border-yellow-200 hover:bg-yellow-100">
                                    <h3 class="font-semibold">Boat monitoring</h3>
                                    <p class="text-sm text-gray-600">See boat occupancy and capacity.</p>
                                </a>

                                <div class="block p-6 bg-yellow-50 rounded-lg border border-yellow-200">
                                    <h3 class="font-semibold">Add schedule</h3>
                                    <p class="text-sm text-gray-600">Use the admin panel to add a new schedule.</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

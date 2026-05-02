<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Book a trip') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('booking.store') }}" class="space-y-6">
                        @csrf

                        <div>
                            <x-input-label for="boat_id" :value="__('Boat')" />
                            <select id="boat_id" name="boat_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Select a boat</option>
                                @foreach($boats as $boat)
                                    <option value="{{ $boat->id }}">{{ $boat->name }} (Capacity: {{ $boat->capacity }})</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('boat_id')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="schedule_id" :value="__('Schedule')" />
                            <select id="schedule_id" name="schedule_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Select a schedule</option>
                                @foreach($schedules as $schedule)
                                    <option value="{{ $schedule->id }}">{{ $schedule->date }} {{ $schedule->time }} (Max {{ $schedule->max_passengers }})</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('schedule_id')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="full_name" :value="__('Full name')" />
                            <x-input id="full_name" class="block mt-1 w-full" type="text" name="full_name" :value="old('full_name', auth()->user()->name)" required autofocus />
                            <x-input-error :messages="$errors->get('full_name')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="age" :value="__('Age')" />
                                <x-input id="age" class="block mt-1 w-full" type="number" name="age" :value="old('age')" required />
                                <x-input-error :messages="$errors->get('age')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="category" :value="__('Category')" />
                                <select id="category" name="category" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                    <option value="adult">Adult</option>
                                    <option value="student">Student</option>
                                    <option value="child">Child</option>
                                    <option value="senior">Senior</option>
                                </select>
                                <x-input-error :messages="$errors->get('category')" class="mt-2" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="address" :value="__('Address')" />
                            <x-input id="address" class="block mt-1 w-full" type="text" name="address" :value="old('address')" required />
                            <x-input-error :messages="$errors->get('address')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="contact_number" :value="__('Contact number')" />
                            <x-input id="contact_number" class="block mt-1 w-full" type="text" name="contact_number" :value="old('contact_number')" required />
                            <x-input-error :messages="$errors->get('contact_number')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="nationality" :value="__('Nationality')" />
                            <x-input id="nationality" class="block mt-1 w-full" type="text" name="nationality" :value="old('nationality')" required />
                            <x-input-error :messages="$errors->get('nationality')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end gap-4">
                            <x-button>{{ __('Submit booking') }}</x-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

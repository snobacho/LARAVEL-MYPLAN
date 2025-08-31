<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            მძღოლების სია
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <table class="table-auto w-full border">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="px-4 py-2">სახელი</th>
                                <th class="px-4 py-2">ელ.ფოსტა</th>
                                <th class="px-4 py-2">ტელეფონი</th>
                                <th class="px-4 py-2">მანქანის მოდელი</th>
                                <th class="px-4 py-2">წელი</th>
                                <th class="px-4 py-2">მართვის მოწმობა</th>
                                <th class="px-4 py-2">მანქანის ფოტო</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($drivers as $driver)
                                <tr>
                                    <td class="border px-4 py-2">{{ $driver->name }}</td>
                                    <td class="border px-4 py-2">{{ $driver->email }}</td>
                                    <td class="border px-4 py-2">{{ $driver->phone }}</td>
                                    <td class="border px-4 py-2">{{ $driver->car_model }}</td>
                                    <td class="border px-4 py-2">{{ $driver->car_year }}</td>
                                    <td class="border px-4 py-2">
                                        @if($driver->license_photo)
                                            <img src="{{ asset('storage/'.$driver->license_photo) }}" class="h-20">
                                        @endif
                                    </td>
                                    <td class="border px-4 py-2">
                                        @if($driver->car_photo)
                                            <img src="{{ asset('storage/'.$driver->car_photo) }}" class="h-20">
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

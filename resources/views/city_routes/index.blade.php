<x-app-layout>
    <h2 class="text-2xl font-bold mb-6">ქალაქების მარშრუტები</h2>
    <div class="mb-4">
        <a style="color: black;" href="{{ route('city-routes.create') }}" 
        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
            ➕ ახალი მარშრუტის დამატება
        </a>
    </div>

    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full border border-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left">მარშრუტი</th>
                    <th class="px-4 py-2 text-left">დრო</th>
                    <th class="px-4 py-2 text-left">ღირსშესანიშნაობები</th>
                    <th class="px-4 py-2 text-center">მოქმედებები</th>
                </tr>
            </thead>
            <tbody>
                @foreach($routes as $route)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-4 py-2 font-semibold">
                            {{ $route->fromCity->name }} → {{ $route->toCity->name }}
                        </td>
                        <td class="px-4 py-2">{{ $route->travel_time }} წთ</td>
                        <td class="px-4 py-2">
                            @if($route->landmarks->count())
                                <ul class="list-disc list-inside text-gray-700">
                                    @foreach($route->landmarks as $landmark)
                                        <li>{{ $landmark->name }}</li>
                                    @endforeach
                                </ul>
                            @else
                                <span class="text-gray-400 italic">არ არის</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 text-center">
                            <a href="{{ route('city-routes.show', $route) }}"
                               class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded mr-2">👁 ნახვა</a>
                            <a href="{{ route('city-routes.edit', $route) }}"
                               class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded mr-2">✏️ რედაქტირება</a>
                            <form action="{{ route('city-routes.destroy', $route) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('ნამდვილად წაშლა გინდა?')"
                                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">🗑 წაშლა</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>

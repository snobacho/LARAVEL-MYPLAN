<x-app-layout>
    <h2 class="text-2xl font-bold mb-6">ღირსშესანიშნაობების სია</h2>

    <div class="mb-4">
        <a href="{{ route('landmarks.create') }}" 
           class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
            ➕ ახალი დამატება
        </a>
    </div>

    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full border border-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left">სურათი</th>
                    <th class="px-4 py-2 text-left">სახელი</th>
                    <th class="px-4 py-2 text-left">აღწერა</th>
                    <th class="px-4 py-2 text-left">ფასი</th>
                    <th class="px-4 py-2 text-left">ღირსშესანიშნაობის დრო</th>
                    <th class="px-4 py-2 text-left">გზის დრო</th>
                    <th class="px-4 py-2 text-center">მოქმედებები</th>
                </tr>
            </thead>
            <tbody>
                @foreach($landmarks as $landmark)
                    <tr class="border-t">
                        <td class="px-4 py-2">
                            @if($landmark->main_image)
                                <img src="{{ asset('storage/'.$landmark->main_image) }}" 
                                     class="w-24 h-16 object-cover rounded">
                            @endif
                        </td>
                        <td class="px-4 py-2 font-semibold">{{ $landmark->name }}</td>
                        <td class="px-4 py-2 text-gray-600">{{ $landmark->description }}</td>
                        <td class="px-4 py-2">{{ $landmark->price }} ₾</td>
                        <td class="px-4 py-2">{{ $landmark->duration }} წთ</td>
                        <td class="px-4 py-2">{{ $landmark->travel_time }} წთ</td>
                        <td class="px-4 py-2 text-center">
                            <a href="{{ route('landmarks.edit', $landmark) }}" 
                               class="text-blue-600 hover:underline mr-2">✏️ რედაქტირება</a>
                            <form action="{{ route('landmarks.destroy', $landmark) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="text-red-600 hover:underline">🗑 წაშლა</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>

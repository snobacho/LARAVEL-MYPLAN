<x-app-layout>
    <h2 class="text-2xl font-bold mb-6">ქალაქების მიმართულებები</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($routes as $route)
            <div class="bg-white shadow-md rounded-lg p-6 hover:shadow-xl transition">
                <h3 class="text-xl font-semibold mb-2">
                    {{ $route->fromCity->name }} → {{ $route->toCity->name }}
                </h3>

                <a style="color: black;" href="{{ route('public.routes.show', $route->id) }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                    დეტალურად ნახვა
                </a>
            </div>
        @endforeach
    </div>
</x-app-layout>

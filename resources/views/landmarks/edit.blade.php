<x-app-layout>
    <h2 class="text-2xl font-bold mb-6">ღირსშესანიშნაობის რედაქტირება</h2>

    <form action="{{ route('landmarks.update', $landmark) }}" 
          method="POST" enctype="multipart/form-data" 
          class="max-w-2xl mx-auto bg-white shadow-md rounded-lg p-6 space-y-6">
        @csrf
        @method('PUT')

        <!-- სახელი -->
        <div>
            <label class="block text-gray-700 font-medium mb-1">სახელი</label>
            <input type="text" name="name" value="{{ old('name', $landmark->name) }}" 
                   class="w-full border border-gray-300 rounded-lg p-2 
                          focus:outline-none focus:ring-2 focus:ring-blue-500 
                          focus:border-blue-500" required>
        </div>

        <!-- აღწერა -->
        <div>
            <label class="block text-gray-700 font-medium mb-1">აღწერა</label>
            <textarea name="description" rows="4"
                      class="w-full border border-gray-300 rounded-lg p-2 
                             focus:outline-none focus:ring-2 focus:ring-blue-500 
                             focus:border-blue-500">{{ old('description', $landmark->description) }}</textarea>
        </div>

        <!-- მთავარი სურათი -->
        <div>
            <label class="block text-gray-700 font-medium mb-1">მთავარი სურათი</label>
            @if($landmark->main_image)
                <img src="{{ asset('storage/'.$landmark->main_image) }}" 
                     class="w-32 h-20 object-cover rounded mb-2">
            @endif
            <input type="file" name="main_image" 
                   class="w-full border border-gray-300 rounded-lg p-2">
        </div>

        <!-- გალერეა -->
        <div>
            <label class="block text-gray-700 font-medium mb-1">გალერეა</label>
            <div class="flex gap-2 mb-2 flex-wrap">
                @if($landmark->gallery)
                    @foreach($landmark->gallery as $img)
                        <img src="{{ asset('storage/'.$img) }}" 
                             class="w-20 h-16 object-cover rounded">
                    @endforeach
                @endif
            </div>
            <input type="file" name="gallery[]" multiple
                   class="w-full border border-gray-300 rounded-lg p-2">
        </div>

        <!-- ფასი -->
        <div>
            <label class="block text-gray-700 font-medium mb-1">ფასი</label>
            <input type="number" name="price" step="0.01" 
                   value="{{ old('price', $landmark->price) }}"
                   class="w-full border border-gray-300 rounded-lg p-2 
                          focus:outline-none focus:ring-2 focus:ring-blue-500 
                          focus:border-blue-500">
        </div>

        <!-- დრო -->
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-gray-700 font-medium mb-1">დრო (ღირსშესანიშნაობაზე)</label>
                <input type="number" name="duration" 
                       value="{{ old('duration', $landmark->duration) }}"
                       class="w-full border border-gray-300 rounded-lg p-2 
                              focus:outline-none focus:ring-2 focus:ring-blue-500 
                              focus:border-blue-500">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-1">გზის დრო</label>
                <input type="number" name="travel_time" 
                       value="{{ old('travel_time', $landmark->travel_time) }}"
                       class="w-full border border-gray-300 rounded-lg p-2 
                              focus:outline-none focus:ring-2 focus:ring-blue-500 
                              focus:border-blue-500">
            </div>
        </div>

        <div>
    <label>Google Place ID</label>
    <input type="text" name="google_place_id" 
           value="{{ old('google_place_id', $landmark->google_place_id ?? '') }}" 
           class="form-control">
</div>


        <!-- ღილაკი -->
        <div class="text-right">
            <button style="color: black;" type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 
                           rounded-lg font-semibold transition">
                განახლება
            </button>
        </div>
    </form>
</x-app-layout>

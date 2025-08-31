<x-app-layout>
    <h2 class="text-2xl font-bold mb-6">ახალი ღირსშესანიშნაობის დამატება</h2>

    <form action="{{ route('landmarks.store') }}" method="POST" enctype="multipart/form-data" 
          class="max-w-2xl mx-auto bg-white shadow-md rounded-lg p-6 space-y-6">
        @csrf

        <!-- სახელი -->
        <div>
            <label class="block text-gray-700 font-medium mb-1">სახელი</label>
            <input type="text" name="name" required
                   class="w-full border border-gray-300 rounded-lg p-2 
                          focus:outline-none focus:ring-2 focus:ring-blue-500 
                          focus:border-blue-500">
        </div>

        <!-- აღწერა -->
        <div>
            <label class="block text-gray-700 font-medium mb-1">აღწერა</label>
            <textarea name="description" rows="4"
                      class="w-full border border-gray-300 rounded-lg p-2 
                             focus:outline-none focus:ring-2 focus:ring-blue-500 
                             focus:border-blue-500"></textarea>
        </div>

        <!-- მთავარი სურათი -->
        <div>
            <label class="block text-gray-700 font-medium mb-1">მთავარი სურათი</label>
            <input type="file" name="main_image" 
                   class="w-full border border-gray-300 rounded-lg p-2">
        </div>

        <!-- გალერეა -->
        <div>
            <label class="block text-gray-700 font-medium mb-1">გალერეა (რამდენიმე)</label>
            <input type="file" name="gallery[]" multiple
                   class="w-full border border-gray-300 rounded-lg p-2">
        </div>

        <!-- ფასი -->
        <div>
            <label class="block text-gray-700 font-medium mb-1">ფასი</label>
            <input type="number" name="price" step="0.01"
                   class="w-full border border-gray-300 rounded-lg p-2 
                          focus:outline-none focus:ring-2 focus:ring-blue-500 
                          focus:border-blue-500">
        </div>

        <!-- დრო და გზის დრო -->
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-gray-700 font-medium mb-1">დრო (ღირსშესანიშნაობაზე)</label>
                <input type="number" name="duration"
                       class="w-full border border-gray-300 rounded-lg p-2 
                              focus:outline-none focus:ring-2 focus:ring-blue-500 
                              focus:border-blue-500">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-1">გზის დრო</label>
                <input type="number" name="travel_time"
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
                    class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 
                           rounded-lg font-semibold transition">
                შენახვა
            </button>
        </div>
    </form>
</x-app-layout>


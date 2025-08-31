<x-app-layout>
    <h2>ქალაქის დამატება</h2>

    <form action="{{ route('cities.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>სახელი</label>
        <input type="text" name="name" required>

        <label>აღწერა</label>
        <textarea name="description"></textarea>

        <label>სურათი</label>
        <input type="file" name="image">
        <div>
            <label>Google Place ID</label>
            <input type="text" name="google_place_id" 
                value="{{ old('google_place_id', $city->google_place_id ?? '') }}" 
                class="form-control">
        </div>


        <button type="submit">შენახვა</button>
    </form>
</x-app-layout>

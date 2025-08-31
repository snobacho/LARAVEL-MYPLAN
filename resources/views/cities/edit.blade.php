<x-app-layout>
    <h2>ქალაქის რედაქტირება</h2>

    <form action="{{ route('cities.update', $city) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>სახელი</label>
        <input type="text" name="name" value="{{ $city->name }}" required>

        <label>აღწერა</label>
        <textarea name="description">{{ $city->description }}</textarea>

        <label>სურათი</label>
        @if($city->image)
            <img src="{{ asset('storage/'.$city->image) }}" width="150"><br>
        @endif
        <input type="file" name="image">
        <div>
            <label>Google Place ID</label>
            <input type="text" name="google_place_id" 
                value="{{ old('google_place_id', $city->google_place_id ?? '') }}" 
                class="form-control">
        </div>

        <button type="submit">განახლება</button>
    </form>
</x-app-layout>

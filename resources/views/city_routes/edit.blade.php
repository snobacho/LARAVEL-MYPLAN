<x-app-layout>
    <h2>მარშრუტის რედაქტირება</h2>

    <form action="{{ route('city-routes.update', $cityRoute) }}" method="POST">
        @csrf
        @method('PUT')

        <label>ქალაქი From</label>
        <select name="city_from" required>
            @foreach($cities as $city)
                <option value="{{ $city->id }}" {{ $city->id == $cityRoute->city_from ? 'selected' : '' }}>
                    {{ $city->name }}
                </option>
            @endforeach
        </select>

        <label>ქალაქი To</label>
        <select name="city_to" required>
            @foreach($cities as $city)
                <option value="{{ $city->id }}" {{ $city->id == $cityRoute->city_to ? 'selected' : '' }}>
                    {{ $city->name }}
                </option>
            @endforeach
        </select>

        <label>გზის დრო (წუთებში)</label>
        <input type="number" name="travel_time" value="{{ old('travel_time', $cityRoute->travel_time) }}">

        <label>მიბმული ღირსშესანიშნაობები</label>
        <select name="landmarks[]" multiple>
            @foreach($landmarks as $landmark)
                <option value="{{ $landmark->id }}" 
                    {{ $cityRoute->landmarks->contains($landmark->id) ? 'selected' : '' }}>
                    {{ $landmark->name }}
                </option>
            @endforeach
        </select>

        <button type="submit">განახლება</button>
    </form>
</x-app-layout>

<x-app-layout>
    <h2>მარშრუტის დამატება</h2>

    <form action="{{ route('city-routes.store') }}" method="POST">
        @csrf
        <label>ქალაქი From</label>
        <select name="city_from" required>
            @foreach($cities as $city)
                <option value="{{ $city->id }}">{{ $city->name }}</option>
            @endforeach
        </select>

        <label>ქალაქი To</label>
        <select name="city_to" required>
            @foreach($cities as $city)
                <option value="{{ $city->id }}">{{ $city->name }}</option>
            @endforeach
        </select>

        <label>გზის დრო (წუთებში)</label>
        <input type="number" name="travel_time">

        <label>ღირსშესანიშნაობები</label>
        <select name="landmarks[]" multiple>
            @foreach($landmarks as $landmark)
                <option value="{{ $landmark->id }}">{{ $landmark->name }}</option>
            @endforeach
        </select>

        <button type="submit">შენახვა</button>
    </form>
</x-app-layout>

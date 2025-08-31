<x-app-layout>
    <h2>ქალაქების სია</h2>

    <a href="{{ route('cities.create') }}">ახალი ქალაქის დამატება</a>

    <ul>
        @foreach($cities as $city)
            <li>
                <strong>{{ $city->name }}</strong><br>
                {{ $city->description }}<br>
                @if($city->image)
                    <img src="{{ asset('storage/'.$city->image) }}" width="120">
                @endif
                <a href="{{ route('cities.edit', $city) }}">რედაქტირება</a>
                <form action="{{ route('cities.destroy', $city) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">წაშლა</button>
                </form>
            </li>
        @endforeach
    </ul>
</x-app-layout>

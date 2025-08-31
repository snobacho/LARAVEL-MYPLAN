<x-app-layout>
    <div class="container">
        <h2>Drivers List</h2>
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Car Model</th>
                <th>Car Photo</th>
                <th>License Photo</th>
                <th>Actions</th>
            </tr>
            @foreach($drivers as $driver)
            <tr>
                <td>{{ $driver->id }}</td>
                <td>{{ $driver->name }}</td>
                <td>{{ $driver->email }}</td>
                <td>{{ $driver->phone }}</td>
              
                <td>{{ $driver->car_model ?? '-' }}</td>
                
                <td>
                    @if($driver->car_photo)
                        <img style="max-width: 50px; object-fit: contain;" src="{{ asset('storage/'.$driver->car_photo) }}" class="h-20">
                    @endif
                </td>

                <td>
                    @if($driver->license_photo)
                        <img style="max-width: 50px; object-fit: contain;" src="{{ asset('storage/'.$driver->license_photo) }}" class="h-20">
                    @endif
                </td>

                <td>
                    <a href="{{ route('admin.drivers.edit', $driver) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.drivers.destroy', $driver) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</x-app-layout>

<x-app-layout>
    <div class="container">
        <h2>Edit Driver</h2>

        <form action="{{ route('admin.drivers.update', $driver) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" value="{{ $driver->name }}" class="form-control">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ $driver->email }}" class="form-control">
            </div>

            <div class="form-group">
                <label>Phone</label>
                <input type="number" name="phone" value="{{ $driver->phone }}" class="form-control">
            </div>

            <div class="form-group">
                <label>Car Model</label>
                <input type="text" name="car_model" value="{{ $driver->car_model }}" class="form-control">
            </div>

            <div class="form-group">
                <label>License Photo</label><br>
                @if($driver->license_photo)
                    <img src="{{ asset('storage/' . $driver->license_photo) }}" width="120" alt="License photo"><br><br>
                @endif
                <input type="file" name="license_photo" class="form-control">
            </div>

            <div class="form-group">
                <label>Car Photo</label><br>
                @if($driver->car_photo)
                    <img src="{{ asset('storage/' . $driver->car_photo) }}" width="120" alt="Car photo"><br><br>
                @endif
                <input type="file" name="car_photo" class="form-control">
            </div>



            <button type="submit" class="btn btn-success">Update</button>
        </form>
    </div>
</x-app-layout>

<x-app-layout>
    <div class="container">
        <h1>Admin Dashboard</h1>

        <div class="space-x-2 mt-4">
            <a href="{{ route('blogs.index') }}" class="btn btn-success">📚 ბლოგები</a>
            <a href="{{ route('cities.index') }}" class="btn btn-primary">🏙️ ქალაქები</a>
            <a href="{{ route('city-routes.index') }}" class="btn btn-info">🛣️ ქალაქების მარშრუტები</a>
            <a href="{{ route('landmarks.index') }}" class="btn btn-warning">🏛️ ღირსშესანიშნაობები</a>
        </div>
    </div>
</x-app-layout>

<style>
    .admin-dashboard-links {
        display: flex;
        gap: 10px;
    }

    .admin-dashboard-links a {
        color: darkblue;
        border: 2px solid darkblue;
        display: inline-block;
        width: 200px;
        padding: 10px 20px;
        border-radius: 20px;
    }

</style>

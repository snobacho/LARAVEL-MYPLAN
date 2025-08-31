<x-app-layout>
    <div class="container">
        <h2>ახალი ბლოგის დამატება</h2>

        <form method="POST" action="{{ route('blogs.store') }}" enctype="multipart/form-data">
            @csrf

            <div>
                <label>სათაური</label>
                <input type="text" name="title" class="form-control" required>
            </div>

            <div>
                <label>შინაარსი</label>
                <textarea name="content" class="form-control" rows="5" required></textarea>
            </div>

            <div>
                <label>სურათი</label>
                <input type="file" name="image" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary mt-3">დამატება</button>
        </form>
    </div>
</x-app-layout>


<x-app-layout>
    <div class="container">
        <h2>ახალი ბლოგის დამატება</h2>

        <form method="POST" action="{{ route('blogs.store') }}" enctype="multipart/form-data">
            @csrf

            <div>
                <label>სათაური</label>
                <input type="text" name="title" class="form-control" required>
            </div>

            <div>
                <label>შინაარსი</label>
                <textarea name="content" class="form-control" rows="5" required></textarea>
            </div>

            <div>
                <label>სურათი</label>
                <input type="file" name="image" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary mt-3">დამატება</button>
        </form>
    </div>
</x-app-layout>







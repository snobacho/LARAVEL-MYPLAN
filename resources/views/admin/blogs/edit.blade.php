<x-app-layout>
    <div class="container">
        <h2>ბლოგის რედაქტირება</h2>

        <form method="POST" action="{{ route('blogs.update', $blog) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="title" class="form-label">სათაური</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $blog->title) }}" required>
            </div>

            <div class="mb-3">
                <label for="content" class="form-label">შინაარსი</label>
                <textarea name="content" class="form-control" rows="5" required>{{ old('content', $blog->content) }}</textarea>
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">სურათი</label>
                @if($blog->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/'.$blog->image) }}" width="120">
                    </div>
                @endif
                <input type="file" name="image" class="form-control">
            </div>

            <button type="submit" class="btn btn-success">განახლება</button>
            <a href="{{ route('blogs.index') }}" class="btn btn-secondary">უკან დაბრუნება</a>
        </form>
    </div>
</x-app-layout>

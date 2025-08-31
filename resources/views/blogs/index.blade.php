<x-app-layout>
    <div class="container py-4">
        <h1 class="mb-4">ბლოგები</h1>

        <div class="row">
            @foreach($blogs as $blog)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        @if($blog->image)
                            <img src="{{ asset('storage/'.$blog->image) }}" class="card-img-top" alt="{{ $blog->title }}">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $blog->title }}</h5>
                            <p class="card-text">{{ Str::limit($blog->content, 100) }}</p>
                            <a href="{{ route('public.blogs.show', $blog) }}" class="btn btn-primary">კითხვის გაგრძელება</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-3">
            {{ $blogs->links() }}
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <div class="container py-4">
        <h1>{{ $blog->title }}</h1>

        @if($blog->image)
            <img src="{{ asset('storage/'.$blog->image) }}" class="img-fluid mb-3" alt="{{ $blog->title }}">
        @endif

        <div class="mb-2 text-muted">
            ავტორი: {{ $blog->user->name ?? 'Admin' }} | {{ $blog->created_at->format('d.m.Y') }}
        </div>

        <p>{{ $blog->content }}</p>

        <a href="{{ route('public.blogs.index') }}" class="btn btn-secondary mt-3">← უკან ბლოგებზე</a>
    </div>
</x-app-layout>

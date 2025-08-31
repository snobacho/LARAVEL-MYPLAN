<x-app-layout>
    <div class="container">
        <h1>ბლოგების სია</h1>

        <a href="{{ route('blogs.create') }}" class="btn btn-primary mb-3">ახალი ბლოგის დამატება</a>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    
                    <th>ID</th>
                    <th>სათაური</th>
                    <th>ავტორი</th>
                    <th>სურათი</th>
                    <th>ქმედებები</th>
                    <th>ნახვა</th>
                </tr>
            </thead>
            <tbody>
                @foreach($blogs as $blog)
                    <tr>
                     

                        <td>{{ $blog->id }}</td>
                        <td>{{ $blog->title }}</td>
                        <td>{{ $blog->user->name ?? '—' }}</td>
                        <td>
                            @if($blog->image)
                                <img src="{{ asset('storage/'.$blog->image) }}" width="80">
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('blogs.edit', $blog) }}" class="btn btn-warning btn-sm">რედაქტირება</a>
                            <form action="{{ route('blogs.destroy', $blog) }}" method="POST" style="display:inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">წაშლა</button>
                            </form>
                        </td>
                        <td><a href="{{ route('public.blogs.show', $blog) }}" class="btn btn-info btn-sm">ნახვა</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>

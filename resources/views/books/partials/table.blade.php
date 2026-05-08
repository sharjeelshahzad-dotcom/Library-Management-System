<div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead>
        <tr>
            <th>Title</th>
            <th>Author</th>
            <th>ISBN</th>
            <th>Category</th>
            <th>Availability</th>
            @if(auth()->user()->isStaff())
                <th class="text-end">Actions</th>
            @endif
        </tr>
        </thead>
        <tbody>
        @forelse($books as $book)
            <tr>
                <td class="fw-semibold">{{ $book->title }}</td>
                <td>{{ $book->author }}</td>
                <td><span class="text-muted">{{ $book->isbn }}</span></td>
                <td>{{ $book->category->name }}</td>
                <td>
                    @if($book->is_available)
                        <span class="badge text-bg-success">{{ $book->quantity_available }}/{{ $book->quantity_total }} available</span>
                    @else
                        <span class="badge text-bg-secondary">Already issued</span>
                    @endif
                </td>
                @if(auth()->user()->isStaff())
                    <td class="text-end">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('books.edit', $book) }}" class="btn btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('books.destroy', $book) }}" method="POST" onsubmit="return confirm('Delete this book?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger rounded-start-0" type="submit"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                @endif
            </tr>
        @empty
            <tr>
                <td colspan="{{ auth()->user()->isStaff() ? 6 : 5 }}" class="text-center text-muted py-4">No books found.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

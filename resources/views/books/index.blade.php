@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <div class="text-uppercase small text-muted fw-semibold">Catalog</div>
        <h1 class="h3 mb-0">Books</h1>
    </div>
    @if(auth()->user()->isStaff())
        <a href="{{ route('books.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add Book</a>
    @endif
</div>

<div class="panel mb-3">
    <div class="row g-3">
        <div class="col-md-5">
            <label class="form-label">Search books</label>
            <input type="search" id="bookSearch" class="form-control" placeholder="Title, author, ISBN, category" value="{{ request('q') }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Category</label>
            <select id="categoryFilter" class="form-select">
                <option value="">All categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Availability</label>
            <select id="availabilityFilter" class="form-select">
                <option value="">All</option>
                <option value="available" @selected(request('availability') === 'available')>Available</option>
                <option value="issued" @selected(request('availability') === 'issued')>Already issued</option>
            </select>
        </div>
    </div>
</div>

<div class="panel">
    <div class="panel-heading">
        <h2 class="h5 mb-0">Book List</h2>
        <span id="searchCount" class="text-muted small">Live search enabled</span>
    </div>
    <div id="booksTable">
        @include('books.partials.table', ['books' => $books])
    </div>
    <div id="booksPagination" class="mt-3">
        {{ $books->links() }}
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    let timer;

    function loadBooks() {
        $.get('{{ route('books.search') }}', {
            q: $('#bookSearch').val(),
            category_id: $('#categoryFilter').val(),
            availability: $('#availabilityFilter').val()
        }).done(function (response) {
            $('#booksTable').html(response.html);
            $('#booksPagination').toggle(!$('#bookSearch').val() && !$('#categoryFilter').val() && !$('#availabilityFilter').val());
            $('#searchCount').text(response.count + ' matching record(s)');
        });
    }

    $('#bookSearch').on('keyup', function () {
        clearTimeout(timer);
        timer = setTimeout(loadBooks, 250);
    });

    $('#categoryFilter, #availabilityFilter').on('change', loadBooks);
});
</script>
@endpush

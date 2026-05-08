@csrf
@if($book->exists)
    @method('PUT')
@endif

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $book->title) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Author</label>
        <input type="text" name="author" class="form-control" value="{{ old('author', $book->author) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">ISBN</label>
        <input type="text" name="isbn" class="form-control" value="{{ old('isbn', $book->isbn) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Category</label>
        <select name="category_id" class="form-select" required>
            <option value="">Select category</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $book->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Total Quantity</label>
        <input type="number" min="1" name="quantity_total" class="form-control" value="{{ old('quantity_total', $book->quantity_total) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Available Quantity</label>
        <input type="number" min="0" name="quantity_available" class="form-control" value="{{ old('quantity_available', $book->quantity_available) }}">
    </div>
</div>

<div class="d-flex gap-2 mt-4">
    <button class="btn btn-primary" type="submit"><i class="bi bi-save"></i> Save Book</button>
    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>

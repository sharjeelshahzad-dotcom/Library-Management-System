@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <div class="text-uppercase small text-muted fw-semibold">Circulation</div>
        <h1 class="h3 mb-0">Issue Book</h1>
    </div>
</div>

<div class="panel">
    <form action="{{ route('transactions.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Book</label>
                <select name="book_id" class="form-select" required>
                    <option value="">Select available book</option>
                    @foreach($books as $book)
                        <option value="{{ $book->id }}" @selected(old('book_id') == $book->id)>
                            {{ $book->title }} - {{ $book->quantity_available }} available
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Member</label>
                <select name="member_id" class="form-select" required>
                    <option value="">Select active member</option>
                    @foreach($members as $member)
                        <option value="{{ $member->id }}" @selected(old('member_id') == $member->id)>{{ $member->name }} ({{ $member->phone }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Issue Date</label>
                <input type="date" name="issue_date" class="form-control" value="{{ old('issue_date', now()->format('Y-m-d')) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Due Date</label>
                <input type="date" name="due_date" class="form-control" value="{{ old('due_date', now()->addDays(14)->format('Y-m-d')) }}" required>
            </div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button class="btn btn-primary" type="submit"><i class="bi bi-arrow-up-right-square"></i> Issue Book</button>
            <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection

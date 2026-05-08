@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <div class="text-uppercase small text-muted fw-semibold">Circulation</div>
        <h1 class="h3 mb-0">Issue / Return Records</h1>
    </div>
    <a href="{{ route('transactions.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Issue Book</a>
</div>

<div class="panel mb-3">
    <form method="GET" class="row g-2">
        <div class="col-md-6">
            <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search book or member">
        </div>
        <div class="col-md-4">
            <select name="status" class="form-select">
                <option value="">All statuses</option>
                <option value="issued" @selected(request('status') === 'issued')>Issued</option>
                <option value="returned" @selected(request('status') === 'returned')>Returned</option>
                <option value="overdue" @selected(request('status') === 'overdue')>Overdue</option>
            </select>
        </div>
        <div class="col-md-2 d-grid">
            <button class="btn btn-outline-primary" type="submit"><i class="bi bi-funnel"></i> Filter</button>
        </div>
    </form>
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
            <tr>
                <th>Book</th>
                <th>Member</th>
                <th>Issue Date</th>
                <th>Due Date</th>
                <th>Return Date</th>
                <th>Status</th>
                <th class="text-end">Action</th>
            </tr>
            </thead>
            <tbody>
            @forelse($transactions as $transaction)
                <tr>
                    <td class="fw-semibold">{{ $transaction->book->title }}</td>
                    <td>{{ $transaction->member->name }}</td>
                    <td>{{ $transaction->issue_date->format('d M Y') }}</td>
                    <td>{{ $transaction->due_date->format('d M Y') }}</td>
                    <td>{{ $transaction->return_date?->format('d M Y') ?? '-' }}</td>
                    <td>
                        @if($transaction->is_overdue)
                            <span class="badge text-bg-danger">Overdue</span>
                        @elseif($transaction->status === 'issued')
                            <span class="badge text-bg-warning">Issued</span>
                        @else
                            <span class="badge text-bg-success">Returned</span>
                        @endif
                    </td>
                    <td class="text-end">
                        @if($transaction->status === 'issued')
                            <form action="{{ route('transactions.return', $transaction) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-sm btn-outline-success" type="submit"><i class="bi bi-check2-circle"></i> Return</button>
                            </form>
                        @else
                            <span class="text-muted small">Done</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No transaction records found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $transactions->links() }}</div>
</div>
@endsection

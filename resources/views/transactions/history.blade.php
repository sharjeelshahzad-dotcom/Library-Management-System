@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <div class="text-uppercase small text-muted fw-semibold">Member Area</div>
        <h1 class="h3 mb-0">My Borrowing History</h1>
    </div>
</div>

@if(! $member)
    <div class="alert alert-warning">No member profile is linked with this login.</div>
@else
    <div class="panel">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                <tr>
                    <th>Book</th>
                    <th>Category</th>
                    <th>Issue Date</th>
                    <th>Due Date</th>
                    <th>Return Date</th>
                    <th>Status</th>
                </tr>
                </thead>
                <tbody>
                @forelse($transactions as $transaction)
                    <tr>
                        <td class="fw-semibold">{{ $transaction->book->title }}</td>
                        <td>{{ $transaction->book->category->name }}</td>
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
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No borrowing history yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($transactions, 'links'))
            <div class="mt-3">{{ $transactions->links() }}</div>
        @endif
    </div>
@endif
@endsection

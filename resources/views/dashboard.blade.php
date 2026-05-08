@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <div class="text-uppercase small text-muted fw-semibold">Dashboard</div>
        <h1 class="h3 mb-0">Welcome, {{ auth()->user()->name }}</h1>
    </div>
</div>

@if(auth()->user()->isStaff())
    <div class="row g-3 mb-4">
        <x-stat-card label="Books" :value="$stats['books']" icon="bi-book" tone="primary" />
        <x-stat-card label="Members" :value="$stats['members']" icon="bi-people" tone="success" />
        <x-stat-card label="Issued" :value="$stats['issued']" icon="bi-arrow-up-right-square" tone="warning" />
        <x-stat-card label="Returned" :value="$stats['returned']" icon="bi-check2-square" tone="info" />
        <x-stat-card label="Overdue" :value="$stats['overdue']" icon="bi-exclamation-triangle" tone="danger" />
    </div>
@else
    <div class="row g-3 mb-4">
        <x-stat-card label="Available Books" :value="$stats['availableBooks']" icon="bi-book" tone="primary" />
        <x-stat-card label="Borrowed" :value="$stats['borrowed']" icon="bi-arrow-up-right-square" tone="warning" />
        <x-stat-card label="Returned" :value="$stats['returned']" icon="bi-check2-square" tone="success" />
        <x-stat-card label="Overdue" :value="$stats['overdue']" icon="bi-exclamation-triangle" tone="danger" />
    </div>
@endif

<div class="panel">
    <div class="panel-heading">
        <h2 class="h5 mb-0">Recent Transactions</h2>
        @if(auth()->user()->isStaff())
            <a href="{{ route('transactions.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle"></i> Issue Book</a>
        @endif
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
            <tr>
                <th>Book</th>
                <th>Member</th>
                <th>Issue</th>
                <th>Due</th>
                <th>Status</th>
            </tr>
            </thead>
            <tbody>
            @forelse($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->book->title }}</td>
                    <td>{{ $transaction->member->name }}</td>
                    <td>{{ $transaction->issue_date->format('d M Y') }}</td>
                    <td>{{ $transaction->due_date->format('d M Y') }}</td>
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
                <tr><td colspan="5" class="text-center text-muted py-4">No transactions found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

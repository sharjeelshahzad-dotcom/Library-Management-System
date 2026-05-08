@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <div class="text-uppercase small text-muted fw-semibold">Records</div>
        <h1 class="h3 mb-0">Members</h1>
    </div>
    <a href="{{ route('members.create') }}" class="btn btn-primary"><i class="bi bi-person-plus"></i> Add Member</a>
</div>

<div class="panel mb-3">
    <form method="GET" class="row g-2">
        <div class="col-md-10">
            <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search by name, email, phone">
        </div>
        <div class="col-md-2 d-grid">
            <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search"></i> Search</button>
        </div>
    </form>
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
            <tr>
                <th>Name</th>
                <th>Contact</th>
                <th>Status</th>
                <th>Login</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            @forelse($members as $member)
                <tr>
                    <td class="fw-semibold">{{ $member->name }}</td>
                    <td>
                        <div>{{ $member->phone }}</div>
                        <div class="text-muted small">{{ $member->email ?: 'No email' }}</div>
                    </td>
                    <td><span class="badge text-bg-{{ $member->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($member->status) }}</span></td>
                    <td>{{ $member->user ? 'Enabled' : 'Not enabled' }}</td>
                    <td class="text-end">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('members.edit', $member) }}" class="btn btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('members.destroy', $member) }}" method="POST" onsubmit="return confirm('Delete this member?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger rounded-start-0" type="submit"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No members found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $members->links() }}</div>
</div>
@endsection

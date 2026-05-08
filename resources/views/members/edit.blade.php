@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <div class="text-uppercase small text-muted fw-semibold">Records</div>
        <h1 class="h3 mb-0">Edit Member</h1>
    </div>
</div>

<div class="panel">
    <form action="{{ route('members.update', $member) }}" method="POST">
        @include('members.form')
    </form>
</div>
@endsection

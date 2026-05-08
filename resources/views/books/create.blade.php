@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <div class="text-uppercase small text-muted fw-semibold">Catalog</div>
        <h1 class="h3 mb-0">Add Book</h1>
    </div>
</div>

<div class="panel">
    <form action="{{ route('books.store') }}" method="POST">
        @include('books.form')
    </form>
</div>
@endsection

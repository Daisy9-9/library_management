@extends('layouts.app')

@section('title', $book->title)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('books.index') }}" class="text-decoration-none"><i class="bi bi-arrow-left"></i> Back to books</a>
    <a href="{{ route('books.edit', $book) }}" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i> Edit</a>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h3 class="mb-1">{{ $book->title }}</h3>
        <p class="text-muted">{{ $book->author }}</p>
        <dl class="row mb-0">
            <dt class="col-sm-3">ISBN</dt>     <dd class="col-sm-9">{{ $book->isbn }}</dd>
            <dt class="col-sm-3">Category</dt> <dd class="col-sm-9"><span class="badge badge-category">{{ $book->category }}</span></dd>
            <dt class="col-sm-3">Year</dt>     <dd class="col-sm-9">{{ $book->published_year }}</dd>
            <dt class="col-sm-3">Copies</dt>
            <dd class="col-sm-9">
                @if ($book->copies > 0)
                    <span class="badge badge-copies">{{ $book->copies }} {{ $book->copies == 1 ? 'copy' : 'copies' }}</span>
                @else
                    <span class="badge text-bg-danger">No copies</span>
                @endif
            </dd>
            <dt class="col-sm-3">Shelf</dt>    <dd class="col-sm-9">{{ $book->shelf ?? '-' }}</dd>
            <dt class="col-sm-3">Status</dt>   <dd class="col-sm-9">{{ $book->status }}</dd>
        </dl>
    </div>
</div>

<h5>Borrowings <span class="badge text-bg-secondary">{{ $borrowings->count() }}</span></h5>
<div class="card border-0 shadow-sm">
    <table class="table align-middle mb-0">
        <thead><tr><th>Member</th><th>Borrowed</th><th>Due</th><th>Returned</th><th>Status</th></tr></thead>
        <tbody>
        @forelse ($borrowings as $b)
            <tr>
                <td>{{ $b->member->full_name }}</td>
                <td>{{ $b->borrow_date->format('d M Y') }}</td>
                <td>{{ $b->due_date->format('d M Y') }}</td>
                <td>{{ $b->return_date?->format('d M Y') ?? '-' }}</td>
                <td>{{ $b->status }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted py-4">This book has never been borrowed.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Books')

@section('content')
{{-- Page title + New book button --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Books <span class="badge text-bg-secondary">{{ $books->total() }}</span></h2>
    <a href="{{ route('books.create') }}" class="btn btn-lib"><i class="bi bi-plus-lg"></i> New book</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">

        {{-- Search + category filter --}}
        <form method="GET" action="{{ route('books.index') }}" class="row g-2 mb-3">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                           placeholder="Search by title or author">
                </div>
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select">
                    <option value="">All categories</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" @selected(request('category') == $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md">
                <button type="submit" class="btn btn-lib w-100">Filter</button>
            </div>
            <div class="col-6 col-md">
                <a href="{{ route('books.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        </form>

        {{-- Books table --}}
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>ISBN</th>
                        <th>Title / Author</th>
                        <th>Category</th>
                        <th>Year</th>
                        <th>Copies</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($books as $book)
                    <tr>
                        <td class="text-muted">{{ $book->isbn }}</td>
                        <td>
                            <div class="fw-semibold">{{ $book->title }}</div>
                            <div class="small text-muted">{{ $book->author }}</div>
                        </td>
                        <td><span class="badge badge-category">{{ $book->category }}</span></td>
                        <td>{{ $book->published_year }}</td>
                        <td>
                            @if ($book->copies > 0)
                                <span class="badge badge-copies">{{ $book->copies }} {{ $book->copies == 1 ? 'copy' : 'copies' }}</span>
                            @else
                                <span class="badge text-bg-danger">No copies</span>
                            @endif
                        </td>

                        {{-- Action buttons --}}
                        <td class="text-end text-nowrap">
                            {{-- View --}}
                            <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-outline-primary" title="View">
                                <i class="bi bi-eye"></i>
                            </a>

                            {{-- Edit --}}
                            <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>

                            {{-- PART 3: Delete button (opens the pop-up) --}}
                            <button type="button" class="btn btn-sm btn-outline-danger" title="Delete"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteModal"
                                    data-action="{{ route('books.destroy', $book) }}"
                                    data-title="{{ $book->title }}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No books found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination: "Showing 1 to 10 of 30 results" + page numbers --}}
    <div class="card-footer bg-white py-3">
        {{ $books->links() }}
    </div>
</div>
@endsection


{{-- PART 4: Delete pop-up + JavaScript --}}
@push('scripts')
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="deleteForm" class="modal-content">
            @csrf
            @method('DELETE')

            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-triangle text-danger"></i> Delete book
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                Delete <strong id="deleteTitle"></strong>? Its borrowings are deleted too. This cannot be undone.
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger"><i class="bi bi-trash"></i> Delete</button>
            </div>
        </form>
    </div>
</div>

<script>
    // When the pop-up opens, copy the clicked book's title + delete URL into it
    document.getElementById('deleteModal').addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        document.getElementById('deleteForm').action = button.dataset.action;
        document.getElementById('deleteTitle').textContent = button.dataset.title;
    });
</script>
@endpush
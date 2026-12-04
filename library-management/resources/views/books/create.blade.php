@extends('layouts.app')

@section('title', 'New book')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3">
                <h4 class="mb-0"><i class="bi bi-plus-lg"></i> New book</h4>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('books.store') }}" novalidate>
                    @csrf

                    <div class="row g-3">
                        {{-- ISBN --}}
                        <div class="col-md-6">
                            <label class="form-label">ISBN <span class="text-danger">*</span></label>
                            <input type="text" name="isbn" value="{{ old('isbn') }}"
                                   class="form-control @error('isbn') is-invalid @enderror"
                                   placeholder="978-0-13-468599-1">
                            @error('isbn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Category --}}
                        <div class="col-md-6">
                            <label class="form-label">Category <span class="text-danger">*</span></label>
                            <select name="category" class="form-select @error('category') is-invalid @enderror">
                                <option value="">Choose...</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat }}" @selected(old('category') == $cat)>{{ $cat }}</option>
                                @endforeach
                            </select>
                            @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Title --}}
                        <div class="col-12">
                            <label class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" value="{{ old('title') }}"
                                   class="form-control @error('title') is-invalid @enderror">
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Author (with person icon) --}}
                        <div class="col-md-6">
                            <label class="form-label">Author <span class="text-danger">*</span></label>
                            <div class="input-group has-validation">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" name="author" value="{{ old('author') }}"
                                       class="form-control @error('author') is-invalid @enderror">
                                @error('author') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        {{-- Year --}}
                        <div class="col-6 col-md-3">
                            <label class="form-label">Year <span class="text-danger">*</span></label>
                            <input type="number" name="published_year" value="{{ old('published_year') }}"
                                   class="form-control @error('published_year') is-invalid @enderror">
                            @error('published_year') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Copies --}}
                        <div class="col-6 col-md-3">
                            <label class="form-label">Copies <span class="text-danger">*</span></label>
                            <input type="number" name="copies" min="0" value="{{ old('copies', 1) }}"
                                   class="form-control @error('copies') is-invalid @enderror">
                            @error('copies') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Shelf (optional) --}}
                        <div class="col-md-6">
                            <label class="form-label">Shelf</label>
                            <input type="text" name="shelf" value="{{ old('shelf') }}"
                                   class="form-control @error('shelf') is-invalid @enderror" placeholder="A-01">
                            @error('shelf') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    {{-- Buttons --}}
                    <div class="mt-4">
                        <button type="submit" class="btn btn-lib"><i class="bi bi-save"></i> Save</button>
                        <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection
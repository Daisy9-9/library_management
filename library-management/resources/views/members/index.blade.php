@extends('layouts.app')

@section('title', 'Members')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Members <span class="badge text-bg-secondary">{{ $members->total() }}</span></h2>
    <a href="{{ route('members.create') }}" class="btn btn-lib"><i class="bi bi-person-plus"></i> New member</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">

        {{-- Search --}}
        <form method="GET" action="{{ route('members.index') }}" class="row g-2 mb-3">
            <div class="col-md-8">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                           placeholder="Search by name or member code">
                </div>
            </div>
            <div class="col-6 col-md-2">
                <button type="submit" class="btn btn-lib w-100">Search</button>
            </div>
            <div class="col-6 col-md-2">
                <a href="{{ route('members.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        </form>

        {{-- Table --}}
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($members as $member)
                    <tr>
                        <td class="text-muted">{{ $member->code }}</td>
                        <td class="fw-semibold">{{ $member->full_name }}</td>
                        <td>{{ $member->email ?? '-' }}</td>
                        <td>{{ $member->phone ?? '-' }}</td>
                        <td>{{ $member->joined_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No members found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($members->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $members->links() }}
        </div>
    @endif
</div>
@endsection
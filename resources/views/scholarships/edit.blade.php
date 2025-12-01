@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Edit Scholarship</h2>

    <form action="{{ route('scholarships.update', $scholarship->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Name:</label>
            <input type="text" name="name" class="form-control"
                   value="{{ $scholarship->name }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Amount:</label>
            <input type="number" step="0.01" name="amount" class="form-control"
                   value="{{ $scholarship->amount }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description:</label>
            <input type="text" name="description" class="form-control"
                   value="{{ $scholarship->description }}">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('scholarships.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection


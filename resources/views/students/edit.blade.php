@extends('layouts.app')

@section('content')
<div class="card shadow-sm p-4">
    <h2>Edit Student</h2>

    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Name:</label>
            <input type="text" name="name" value="{{ $student->name }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email:</label>
            <input type="email" name="email" value="{{ $student->email }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Course:</label>
            <input type="text" name="course" value="{{ $student->course }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Scholarships:</label>
            <select name="scholarship_ids[]" class="form-control" multiple>
                @foreach ($scholarships as $sch)
                    <option value="{{ $sch->id }}"
                        {{ $student->scholarships->contains($sch->id) ? 'selected' : '' }}>
                        {{ $sch->name }}
                    </option>
                @endforeach
            </select>

            <small class="text-muted">Hold CTRL (Windows) or CMD (Mac) to select multiple.</small>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection

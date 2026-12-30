@extends('layouts.app')
@section('title', $student->exists ? 'Edit Student' : 'Add Student')

@section('content')
    <h1>{{ $student->exists ? 'Edit Student' : 'Add Student' }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <p id="jsError" class="text-danger" role="alert"></p>

    <form id="studentForm" method="POST" data-draft="{{ $student->exists ? '' : 'studentDraft' }}"
          action="{{ $student->exists ? route('students.update', $student) : route('students.store') }}">
        @csrf
        @if ($student->exists)
            @method('PUT')
        @endif

        <div class="form-grid">
            <div>
                <label class="form-label" for="roll_no">Roll No</label>
                <input class="form-control" id="roll_no" name="roll_no" maxlength="20" required value="{{ old('roll_no', $student->roll_no) }}">
            </div>
            <div>
                <label class="form-label" for="name">Name</label>
                <input class="form-control" id="name" name="name" maxlength="100" required value="{{ old('name', $student->name) }}">
            </div>
            <div>
                <label class="form-label" for="email">Email</label>
                <input class="form-control" type="email" id="email" name="email" maxlength="150" required value="{{ old('email', $student->email) }}">
            </div>
            <div>
                <label class="form-label" for="branch">Branch</label>
                <select class="form-select" id="branch" name="branch" required>
                    <option value="">Select branch</option>
                    @foreach (['CSE', 'ECE', 'EE', 'ME', 'CE'] as $branch)
                        <option value="{{ $branch }}" @selected(old('branch', $student->branch) === $branch)>{{ $branch }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label" for="semester">Semester</label>
                <input class="form-control" type="number" id="semester" name="semester" min="1" max="8" required value="{{ old('semester', $student->semester) }}">
            </div>
            <div>
                <label class="form-label" for="marks">Marks (0-100)</label>
                <input class="form-control" type="number" id="marks" name="marks" min="0" max="100" required value="{{ old('marks', $student->marks) }}">
            </div>
        </div>

        <button class="btn btn-success mt-3">Save</button>
    </form>
@endsection

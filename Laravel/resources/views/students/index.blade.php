@extends('layouts.app')
@section('title', 'Students')

@section('content')
    <h1>Students</h1>

    <form method="GET" action="{{ route('students.index') }}" class="d-flex gap-2 mb-3" role="search">
        <label for="search" class="visually-hidden">Search</label>
        <input id="search" name="search" class="form-control" value="{{ $search }}" placeholder="Search by name or roll no">
        <button class="btn btn-primary">Search</button>
    </form>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr><th>Roll No</th><th>Name</th><th>Email</th><th>Branch</th><th>Sem</th><th>Marks</th><th>Grade</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    <tr>
                        {{-- @{{ }} escapes output, which prevents XSS --}}
                        <td>{{ $student->roll_no }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->branch }}</td>
                        <td>{{ $student->semester }}</td>
                        <td>{{ $student->marks }}</td>
                        <td>{{ $calculator->grade($student->marks) }}</td>
                        <td class="text-nowrap">
                            <a class="btn btn-sm btn-warning" href="{{ route('students.edit', $student) }}">Edit</a>
                            <form method="POST" action="{{ route('students.destroy', $student) }}" class="d-inline delete-form">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8">No students found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $students->links('pagination::bootstrap-5') }}
@endsection

@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4 text-center">Manage Student</h3>

    {{-- Student Basic Info --}}
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Student Information
        </div>
        <div class="card-body">
            <p><strong>Name:</strong> {{ $student->student_name }}</p>
            <p><strong>Date of Birth:</strong> {{ $student->dob }}</p>
            <p><strong>Address:</strong> {{ $student->address }}</p>
            <p><strong>Status:</strong> {{ ucfirst($student->status) }}</p>
        </div>
    </div>

    {{-- Student Records --}}
    <div class="card">
        <div class="card-header bg-secondary text-white">
            Student Records
        </div>
        <div class="card-body">
            @if($studentRecord->isEmpty())
                <p>No records found for this student.</p>
            @else
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Record Type</th>
                            <th>Details</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($studentRecord as $index => $record)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $record->type ?? 'N/A' }}</td>
                                <td>{{ $record->details ?? 'N/A' }}</td>
                                <td>{{ $record->created_at->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('student') }}" class="btn btn-secondary">Back to Student List</a>
    </div>
</div>
@endsection

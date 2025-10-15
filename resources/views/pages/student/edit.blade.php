@extends('layouts.app')

@section('content')

<div class="container">

    <h3 align="center" class="mt-5">Student Management</h3>

    <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-8">

            {{-- Error Message --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="form-area">
                <form method="POST" action="{{ route('student.update', $student->id) }}">
                    @csrf
                    @method('PUT') {{-- ✅ Laravel এর convention অনুযায়ী update এর জন্য PUT/PATCH use করতে হয় --}}

                    <div class="row">
                        <div class="col-md-6">
                            <label>Student Name</label>
                            <input class="form-control" name="student_name" value="{{ old('student_name', $student->student_name) }}">
                            @error('student_name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label>Student DOB</label>
                            <input type="date" class="form-control" name="dob" value="{{ old('dob', $student->dob) }}">
                            @error('dob')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-12">
                            <label>Address</label>
                            <input class="form-control" name="address" value="{{ old('address', $student->address) }}">
                            @error('address')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-12">
                            <input type="submit" class="btn btn-primary" value="Update">
                            <a href="{{ route('student.edit',$student->id) }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

@endsection

@push('css')
@endpush

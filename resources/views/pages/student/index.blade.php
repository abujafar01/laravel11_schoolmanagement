@extends('layouts.app')

@section('content')

<div class="container">
    <h3 align="center" class="mt-5">School Management</h3>

    <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-8">

            {{-- সফল মেসেজ --}}
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            {{-- এরর মেসেজ --}}
            @if (session('error'))
                <div class="alert alert-warning" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            {{-- ভ্যালিডেশন এরর লিস্ট --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- ফর্ম --}}
            <div class="form-area">
                <form method="POST" action="{{ route('student.save') }}">
                    @csrf

                    <div class="row">
                        <div class="col-md-6">
                            <label>Student Name</label>
                            <input class="form-control" name="student_name" value="{{ old('student_name') }}">
                            @error('student_name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label>Student DOB</label>
                            <input type="date" class="form-control" name="dob" value="{{ old('dob') }}">
                            @error('dob')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-12">
                            <label>Address</label>
                            <input class="form-control" name="address" value="{{ old('address') }}">
                            @error('address')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 mt-3">
                            <input type="submit" class="btn btn-warning" value="Register Now">
                        </div>
                    </div>
                </form>
            </div>

            {{-- টেবিল --}}
            <table class="table table-dark mt-5">
                <thead>
                    <tr>
                        <th scope="col">SL No</th>
                        <th scope="col">Student Name</th>
                        <th scope="col">DOB</th>
                        <th scope="col">Address</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $key => $student)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $student->student_name }}</td>
                            <td>{{ $student->dob }}</td>
                            <td>{{ $student->address }}</td>
                            <td>
                                {{-- Edit --}}
                               <form action="{{ route('student.edit', $student->id) }}" method="GET" style="display:inline">
                                    <button class="btn btn-primary btn-sm">Edit</button>
                                </form>


                                {{-- Delete --}}
                                <form method="POST" action="{{ route('student.delete', $student->id) }}" style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Delete</button>
                                </form>

                                {{-- Manage --}}
                                <form action="{{ route('student.manage', $student->id) }}" style="display:inline">
                                    <button class="btn btn-warning btn-sm">Manage</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</div>

@endsection

@push('css')
{{-- কাস্টম CSS থাকলে এখানে যুক্ত করতে পারো --}}
@endpush

@extends('layouts.app')

@section('title', 'Edit Student')

@section('header-actions')
    <a href="{{ route('students.index') }}" class="button-secondary">Back to list</a>
@endsection

@section('content')
    <h2 class="section-title">Edit Student</h2>

    <form method="POST" action="{{ route('students.update', $student->id) }}">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div>
                <label for="first_name">First Name</label>
                <input id="first_name" type="text" name="first_name" value="{{ old('first_name', $student->first_name) }}">
                @if($errors->has('first_name'))
                    <p class="help-text">{{ $errors->first('first_name') }}</p>
                @endif
            </div>

            <div>
                <label for="last_name">Last Name</label>
                <input id="last_name" type="text" name="last_name" value="{{ old('last_name', $student->last_name) }}">
                @if($errors->has('last_name'))
                    <p class="help-text">{{ $errors->first('last_name') }}</p>
                @endif
            </div>

            <div>
                <label for="course">Course</label>
                <input id="course" type="text" name="course" value="{{ old('course', $student->course) }}">
                @if($errors->has('course'))
                    <p class="help-text">{{ $errors->first('course') }}</p>
                @endif
            </div>

            <div>
                <label for="year_level">Year Level</label>
                <input id="year_level" type="number" name="year_level" value="{{ old('year_level', $student->year_level) }}" min="1" max="4">
                @if($errors->has('year_level'))
                    <p class="help-text">{{ $errors->first('year_level') }}</p>
                @endif
            </div>

            <div style="grid-column: 1 / -1;">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $student->email) }}">
                @if($errors->has('email'))
                    <p class="help-text">{{ $errors->first('email') }}</p>
                @endif
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="button">Update Student</button>
            <a href="{{ route('students.index') }}" class="button-secondary">Cancel</a>
        </div>
    </form>
@endsection

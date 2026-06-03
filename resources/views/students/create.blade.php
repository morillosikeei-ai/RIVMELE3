@extends('layouts.app')

@section('title', 'Add Student')

@section('header-actions')
    <a href="{{ route('students.index') }}" class="button-secondary">Back to list</a>
@endsection

@section('content')
    <h2 class="section-title">Add New Student</h2>

    <form method="POST" action="{{ route('students.store') }}">
        @csrf

        <div class="form-grid">
            <div>
                <label for="first_name">First Name</label>
                <input id="first_name" type="text" name="first_name" value="{{ old('first_name') }}" placeholder="Juan">
                @if($errors->has('first_name'))
                    <p class="help-text">{{ $errors->first('first_name') }}</p>
                @endif
            </div>

            <div>
                <label for="last_name">Last Name</label>
                <input id="last_name" type="text" name="last_name" value="{{ old('last_name') }}" placeholder="Dela Cruz">
                @if($errors->has('last_name'))
                    <p class="help-text">{{ $errors->first('last_name') }}</p>
                @endif
            </div>

            <div>
                <label for="course">Course</label>
                <input id="course" type="text" name="course" value="{{ old('course') }}" placeholder="BS Computer Science">
                @if($errors->has('course'))
                    <p class="help-text">{{ $errors->first('course') }}</p>
                @endif
            </div>

            <div>
                <label for="year_level">Year Level</label>
                <input id="year_level" type="number" name="year_level" value="{{ old('year_level') }}" min="1" max="4" placeholder="1">
                @if($errors->has('year_level'))
                    <p class="help-text">{{ $errors->first('year_level') }}</p>
                @endif
            </div>

            <div style="grid-column: 1 / -1;">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="juan@example.com">
                @if($errors->has('email'))
                    <p class="help-text">{{ $errors->first('email') }}</p>
                @endif
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="button">Add Student</button>
            <a href="{{ route('students.index') }}" class="button-secondary">Cancel</a>
        </div>
    </form>
@endsection

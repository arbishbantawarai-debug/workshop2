@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <section class="panel">
        <h1>Student details</h1>
        <dl>
            <dt>ID</dt><dd>{{ $student->id }}</dd>
            <dt>Name</dt><dd>{{ $student->name }}</dd>
            <dt>Email</dt><dd>{{ $student->email }}</dd>
            <dt>Phone</dt><dd>{{ $student->phone }}</dd>
            <dt>Address</dt><dd>{{ $student->address ?: '—' }}</dd>
            <dt>Date of birth</dt><dd>{{ $student->date_of_birth?->format('Y-m-d') ?? '—' }}</dd>
        </dl>
        <div class="actions">
            <a class="button" href="{{ route('students.edit', $student) }}">Edit student</a>
            <a class="button secondary" href="{{ route('students.index') }}">Back to students</a>
        </div>
    </section>
@endsection

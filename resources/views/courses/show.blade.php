@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <section class="panel">
        <h1>Course details</h1>
        <dl>
            <dt>ID</dt><dd>{{ $course->id }}</dd>
            <dt>Name</dt><dd>{{ $course->name }}</dd>
            <dt>Description</dt><dd>{{ $course->description ?: '—' }}</dd>
            <dt>Duration</dt><dd>{{ $course->duration }} weeks</dd>
            <dt>Fee</dt><dd>{{ number_format((float) $course->fee, 2) }}</dd>
            <dt>Difficulty</dt><dd>{{ $course->difficulty }}</dd>
            <dt>Status</dt><dd>{{ $course->is_active ? 'Active' : 'Inactive' }}</dd>
        </dl>
        <div class="actions">
            <a class="button" href="{{ route('courses.edit', $course) }}">Edit course</a>
            <a class="button secondary" href="{{ route('courses.index') }}">Back to courses</a>
        </div>
    </section>
@endsection

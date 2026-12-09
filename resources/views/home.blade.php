@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <section class="panel">
        <h1>Training Institute Management</h1>
        <p class="muted">Workshop 1: manage student and course records.</p>
        <div class="grid">
            <article class="card">
                <h2>Students</h2>
                <p>Create, view, edit, and delete student records.</p>
                <a class="button" href="{{ route('students.index') }}">Manage students</a>
            </article>
            <article class="card">
                <h2>Courses</h2>
                <p>Create, view, edit, and delete course records.</p>
                <a class="button" href="{{ route('courses.index') }}">Manage courses</a>
            </article>
        </div>
    </section>
@endsection

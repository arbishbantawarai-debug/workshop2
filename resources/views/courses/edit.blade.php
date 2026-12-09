@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <section class="panel">
        <h1>Edit course</h1>
        <form action="{{ route('courses.update', $course) }}" method="POST">
            @csrf
            @method('PUT')
            @include('courses._form', ['submitLabel' => 'Save changes'])
        </form>
    </section>
@endsection

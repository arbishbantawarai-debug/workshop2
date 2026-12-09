@extends('layouts.app')

@section('title', 'Add Course')

@section('content')
    <section class="panel">
        <h1>Add course</h1>
        <form action="{{ route('courses.store') }}" method="POST">
            @csrf
            @include('courses._form', ['submitLabel' => 'Create course'])
        </form>
    </section>
@endsection

@extends('layouts.app')

@section('title', 'Add Student')

@section('content')
    <section class="panel">
        <h1>Add student</h1>
        <form action="{{ route('students.store') }}" method="POST">
            @csrf
            @include('students._form', ['submitLabel' => 'Create student'])
        </form>
    </section>
@endsection

@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <section class="panel">
        <h1>Edit student</h1>
        <form action="{{ route('students.update', $student) }}" method="POST">
            @csrf
            @method('PUT')
            @include('students._form', ['submitLabel' => 'Save changes'])
        </form>
    </section>
@endsection

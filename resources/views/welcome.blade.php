@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
    <section class="panel">
        <h1>Training Institute</h1>
        <p class="muted">Manage courses and shared student records.</p>
        <div class="actions">
            <a class="button" href="{{ route('register') }}">Register</a>
            <a class="button secondary" href="{{ route('login') }}">Login</a>
        </div>
    </section>
@endsection

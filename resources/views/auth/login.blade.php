@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <section class="panel">
        <h1>Login</h1>

        @if ($errors->has('email'))
            <div class="notice errors">{{ $errors->first('email') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required>
            </div>
            <button class="button" type="submit">Login</button>
        </form>
    </section>
@endsection

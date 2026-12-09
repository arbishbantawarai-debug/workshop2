@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="actions" style="justify-content:space-between; margin-bottom:1rem">
        <div>
            <h1>Students</h1>
            <p class="muted">Student records</p>
        </div>
        <a class="button" href="{{ route('students.create') }}">Add student</a>
    </div>

    <section class="panel table-wrap">
        <table>
            <thead>
                <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td>{{ $student->id }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->phone }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('students.show', $student) }}">View</a>
                                <a href="{{ route('students.edit', $student) }}">Edit</a>
                                <form action="{{ route('students.destroy', $student) }}" method="POST" onsubmit="return confirm('Delete this student?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="button danger" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="muted">No students have been added yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $students->links() }}
    </section>
@endsection

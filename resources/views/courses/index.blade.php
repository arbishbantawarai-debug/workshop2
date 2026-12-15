@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="actions" style="justify-content:space-between; margin-bottom:1rem">
        <div>
            <h1>Courses</h1>
            <p class="muted">Course records</p>
        </div>
        <a class="button" href="{{ route('courses.create') }}">Add course</a>
    </div>

    <div class="form-group" style="margin-bottom:1rem">
        <label for="course-search">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search by course name...">
    </div>

    <section class="panel table-wrap">
        <table>
            <thead>
                <tr><th>ID</th><th>Name</th><th>Duration</th><th>Fee</th><th>Difficulty</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody id="course-results">
                @forelse ($courses as $course)
                    <tr>
                        <td>{{ $course->id }}</td>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->duration }} weeks</td>
                        <td>{{ number_format((float) $course->fee, 2) }}</td>
                        <td>{{ $course->difficulty }}</td>
                        <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('courses.show', $course) }}">View</a>
                                <a href="{{ route('courses.edit', $course) }}">Edit</a>
                                <form action="{{ route('courses.destroy', $course) }}" method="POST" onsubmit="return confirm('Delete this course?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="button danger" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="muted">No courses have been added yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $courses->links() }}
    </section>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        let searchTimeout;
        let courseController = null;

        function escapeHtml(value) {
            const element = document.createElement('div');
            element.textContent = value ?? '';
            return element.innerHTML;
        }

        async function searchCourses(search) {
            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();
            const params = new URLSearchParams({ search });

            try {
                const response = await fetch(`{{ route('courses.search') }}?${params}`, {
                    signal: courseController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Search failed with status ${response.status}`);
                }

                const text = await response.text();
                const jsonText = text
                    .replace(/^```php\s*/i, '')
                    .replace(/```\s*$/i, '')
                    .trim();
                const courses = JSON.parse(jsonText);

                if (courses.length === 0) {
                    courseResults.innerHTML = '<tr><td colspan="7" class="muted">No courses found.</td></tr>';
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                courseResults.innerHTML = '<tr><td colspan="7" class="muted">Unable to load courses. Please try again.</td></tr>';
                console.error(error);
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 300);
        });

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            return `
                <tr>
                    <td>${course.id}</td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${Number(course.duration)} weeks</td>
                    <td>${Number(course.fee).toFixed(2)}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${course.is_active ? 'Active' : 'Inactive'}</td>
                    <td>
                        <div class="actions">
                            <a href="/courses/${course.id}">View</a>
                            <a href="/courses/${course.id}/edit">Edit</a>
                            <form action="/courses/${course.id}" method="POST" onsubmit="return confirm('Delete this course?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="button danger">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }
    </script>
@endsection

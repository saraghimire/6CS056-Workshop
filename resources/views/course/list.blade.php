@extends('layouts.app')

@section('title', 'Courses')

@section('content')

    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}">Add New Course</a>

    <br><br>

    <div class="form-group">
        <label for="course-search">Search Courses</label>
        <input type="search" id="course-search"
               placeholder="Search by course name...">
    </div>

    <br>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">
            @forelse ($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }}</td>
                    <td>{{ $course->fee }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course->id) }}">View</a> |
                        <a href="{{ route('courses.edit', $course->id) }}">Edit</a> |
                        <form action="{{ route('courses.destroy', $course->id) }}"
                              method="POST" style="display:inline;"
                              onsubmit="return confirm('Are you sure you want to delete this course?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

@endsection

@push('scripts')
<script>
    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');

    let searchTimeout;
    let searchController = null;

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    function buildTableRow(course) {
        const csrfToken = document.querySelector(
            'meta[name="csrf-token"]'
        )?.getAttribute('content') ?? '';

        return `
            <tr>
                <td>${escapeHtml(course.id)}</td>
                <td>${escapeHtml(course.name)}</td>
                <td>${escapeHtml(course.duration)}</td>
                <td>Rs. ${Number(course.fee).toFixed(2)}</td>
                <td>${escapeHtml(course.difficulty)}</td>
                <td>${course.is_active ? 'Active' : 'Inactive'}</td>
                <td>
                    <a href="/courses/${encodeURIComponent(course.id)}">View</a> |
                    <a href="/courses/${encodeURIComponent(course.id)}/edit">Edit</a> |
                    <form action="/courses/${encodeURIComponent(course.id)}"
                          method="POST" style="display:inline;"
                          onsubmit="return confirm('Are you sure you want to delete this course?')">
                        <input type="hidden" name="_token" value="${csrfToken}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        `;
    }

    async function searchCourses(search) {
        if (searchController) {
            searchController.abort();
        }

        searchController = new AbortController();

        const params = new URLSearchParams({ search: search });

        try {
            const response = await fetch(
                `/courses/search?${params.toString()}`,
                {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    signal: searchController.signal
                }
            );

            if (!response.ok) {
                throw new Error('Course search failed.');
            }

            const courses = await response.json();

            courseResults.innerHTML = courses.length
                ? courses.map(buildTableRow).join('')
                : '<tr><td colspan="7">No courses found.</td></tr>';

        } catch (error) {
            if (error.name === 'AbortError') return;

            console.error('Course search error:', error);

            courseResults.innerHTML =
                '<tr><td colspan="7">Unable to load courses. Please try again.</td></tr>';
        }
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimeout);

        searchTimeout = setTimeout(() => {
            searchCourses(this.value);
        }, 300);
    });
</script>
@endpush

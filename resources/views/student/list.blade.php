@extends('layouts.app')

@section('title', 'Students')

@section('content')

    <h1>Students</h1>

    <a href="{{ route('students.create') }}">Add New Student</a>

    <br><br>

    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input type="search" id="student-search"
               placeholder="Search by student name...">
    </div>

    <br>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            <tr>
                <td colspan="5">Loading students...</td>
            </tr>
        </tbody>
    </table>

    <br>

    <div>
        <button type="button" id="previous-page" disabled>Previous</button>
        <span id="page-info">Page 1 of 1</span>
        <button type="button" id="next-page" disabled>Next</button>
    </div>

@endsection

@push('scripts')
<script>
    const studentSearch = document.querySelector('#student-search');
    const studentTableBody = document.querySelector('#student-table-body');
    const previousButton = document.querySelector('#previous-page');
    const nextButton = document.querySelector('#next-page');
    const pageInfo = document.querySelector('#page-info');

    let currentPage = 1;
    let lastPage = 1;
    let searchTimeout;
    let studentController = null;

    async function loadStudents(page = 1) {
        if (studentController) studentController.abort();

        studentController = new AbortController();

        const params = new URLSearchParams({
            search: studentSearch.value,
            page: page
        });

        try {
            const response = await fetch(
                `/students/data?${params.toString()}`,
                {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    signal: studentController.signal
                }
            );

            if (!response.ok) {
                throw new Error('Unable to load students.');
            }

            const data = await response.json();

            currentPage = data.current_page;
            lastPage = data.last_page;

            renderStudents(data.students);
            updatePagination();

        } catch (error) {
            if (error.name === 'AbortError') return;

            console.error('Student loading error:', error);
            studentTableBody.innerHTML =
                '<tr><td colspan="5">Unable to load students. Please try again.</td></tr>';
        }
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    function renderStudents(students) {
        if (students.length === 0) {
            studentTableBody.innerHTML =
                '<tr><td colspan="5">No students found.</td></tr>';
            return;
        }

        const csrfToken = document.querySelector(
            'meta[name="csrf-token"]'
        )?.getAttribute('content') ?? '';

        studentTableBody.innerHTML = students.map(student => `
            <tr>
                <td>${escapeHtml(student.id)}</td>
                <td>${escapeHtml(student.name)}</td>
                <td>${escapeHtml(student.email)}</td>
                <td>${escapeHtml(student.phone)}</td>
                <td>
                    <a href="/students/${encodeURIComponent(student.id)}">View</a> |
                    <a href="/students/${encodeURIComponent(student.id)}/edit">Edit</a> |
                    <form action="/students/${encodeURIComponent(student.id)}"
                          method="POST" style="display:inline;"
                          onsubmit="return confirm('Are you sure you want to delete this student?')">
                        <input type="hidden" name="_token" value="${csrfToken}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        `).join('');
    }

    function updatePagination() {
        pageInfo.textContent = `Page ${currentPage} of ${lastPage}`;
        previousButton.disabled = currentPage <= 1;
        nextButton.disabled = currentPage >= lastPage;
    }

    previousButton.addEventListener('click', function () {
        if (currentPage > 1) loadStudents(currentPage - 1);
    });

    nextButton.addEventListener('click', function () {
        if (currentPage < lastPage) loadStudents(currentPage + 1);
    });

    studentSearch.addEventListener('input', function () {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => loadStudents(1), 300);
    });

    loadStudents(1);
</script>
@endpush

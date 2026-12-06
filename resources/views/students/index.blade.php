@extends('components.layouts.app')

@section('title', 'Students List')

@section('content')

    <x-navbar />

    <h1>Students List</h1>

    <x-alert />

    <a href="{{ route('students.create') }}">Add New Student</a>

    <br><br>

    <label for="student-search">Search Students:</label>
    <input
        type="text"
        id="student-search"
        placeholder="Search by name, email or phone..."
    >

    <br><br>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Date of Birth</th>
                <th>Age</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            <tr>
                <td colspan="8">Loading students...</td>
            </tr>
        </tbody>
    </table>

    <br>

    <button type="button" id="previous-page" disabled>
        Previous
    </button>

    <span id="page-info">Page 1</span>

    <button type="button" id="next-page" disabled>
        Next
    </button>

    <x-footer />

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('student-search');
            const tableBody = document.getElementById('student-table-body');
            const previousButton = document.getElementById('previous-page');
            const nextButton = document.getElementById('next-page');
            const pageInfo = document.getElementById('page-info');

            const dataUrl = @json(route('students.data'));
            const csrfToken = @json(csrf_token());

            let currentPage = 1;
            let lastPage = 1;
            let debounceTimer;
            let controller = null;

            function escapeHtml(value) {
                return String(value ?? '').replace(/[&<>"']/g, function (character) {
                    return {
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#039;'
                    }[character];
                });
            }

            function renderStudents(students) {
                if (!students || students.length === 0) {
                    tableBody.innerHTML = `
                        <tr>
                            <td colspan="8">No students found.</td>
                        </tr>
                    `;
                    return;
                }

                tableBody.innerHTML = students.map(function (student) {
                    return `
                        <tr>
                            <td>${escapeHtml(student.id)}</td>
                            <td>${escapeHtml(student.name)}</td>
                            <td>${escapeHtml(student.email)}</td>
                            <td>${escapeHtml(student.phone)}</td>
                            <td>${escapeHtml(student.address)}</td>
                            <td>${escapeHtml(student.date_of_birth)}</td>
                            <td>${escapeHtml(student.age)}</td>
                            <td>
                                <a href="${escapeHtml(student.edit_url)}">Edit</a>

                                <form
                                    action="${escapeHtml(student.delete_url)}"
                                    method="POST"
                                    style="display:inline;"
                                    onsubmit="return confirm('Are you sure you want to delete this student?')"
                                >
                                    <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    `;
                }).join('');
            }

            function updateStudentPagination() {
                pageInfo.textContent = `Page ${currentPage} of ${lastPage}`;

                previousButton.disabled = currentPage <= 1;
                nextButton.disabled = currentPage >= lastPage;
            }

            async function loadStudents(page = 1) {
                if (controller) {
                    controller.abort();
                }

                controller = new AbortController();

                tableBody.innerHTML = `
                    <tr>
                        <td colspan="8">Loading students...</td>
                    </tr>
                `;

                const params = new URLSearchParams({
                    search: searchInput.value,
                    page: page
                });

                try {
                    const response = await fetch(`${dataUrl}?${params}`, {
                        headers: {
                            'Accept': 'application/json'
                        },
                        signal: controller.signal
                    });

                    if (!response.ok) {
                        throw new Error(`Request failed: ${response.status}`);
                    }

                    const data = await response.json();

                    currentPage = data.current_page;
                    lastPage = data.last_page;

                    renderStudents(data.students);
                    updateStudentPagination();

                } catch (error) {
                    if (error.name === 'AbortError') {
                        return;
                    }

                    console.error('Error loading students:', error);

                    tableBody.innerHTML = `
                        <tr>
                            <td colspan="8">
                                Unable to load students. Please try again.
                            </td>
                        </tr>
                    `;
                }
            }

            previousButton.addEventListener('click', function () {
                if (currentPage > 1) {
                    loadStudents(currentPage - 1);
                }
            });

            nextButton.addEventListener('click', function () {
                if (currentPage < lastPage) {
                    loadStudents(currentPage + 1);
                }
            });

            searchInput.addEventListener('input', function () {
                clearTimeout(debounceTimer);

                debounceTimer = setTimeout(function () {
                    loadStudents(1);
                }, 300);
            });

            // Load the first page when the page opens.
            loadStudents(1);
        });
    </script>

@endsection

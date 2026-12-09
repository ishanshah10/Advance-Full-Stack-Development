@extends('layouts.app')

@section('title', 'Students')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Students</h1>

    <a href="{{ route('students.create') }}"
       class="btn btn-primary">
        + Add Student
    </a>
</div>
<div class="mb-3">
    <input
        type="search"
        id="student-search"
        class="form-control"
        placeholder="Search students..."
    >
</div>
<div class="table-responsive">
    <table class="table table-striped align-middle">

        <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Date of Birth</th>
            <th class="text-end">Actions</th>
        </tr>
        </thead>

        <tbody id="student-table-body">

    <tr>
        <td colspan="6">
            Students will be loaded...
        </td>
    </tr>

</tbody>

    </table>
</div>

<div id="student-pagination">

    <button
        type="button"
        id="student-previous"
        class="btn btn-secondary"
        disabled>
        Previous
    </button>

    <span id="student-page">
        Page 1
    </span>

    <button
        type="button"
        id="student-next"
        class="btn btn-secondary">
        Next
    </button>

</div>

<script>

let currentStudentPage = 1;

let lastStudentPage = 1;

let studentController = null;
let studentSearchTimeout;
    function renderStudents(data)
{
    let studentTableRows = '';

    if (data.students.length === 0)
    {
        return `
            <tr>
                <td colspan="6">
                    No students found.
                </td>
            </tr>
        `;
    }

    data.students.forEach((student, index) => {

        studentTableRows += `
            <tr>
                <td>${index + 1}</td>

                <td>${student.name}</td>

                <td>${student.email}</td>

                <td>${student.phone}</td>

                <td>
    ${new Date(
        student.date_of_birth
    ).toLocaleDateString()}
</td>
            <td class="text-end">

    <a
        href="/students/${student.id}"
        class="btn btn-sm btn-info"
    >
        View
    </a>

    <a
        href="/students/${student.id}/edit"
        class="btn btn-sm btn-warning"
    >
        Edit
    </a>

    <form
        action="/students/${student.id}"
        method="POST"
        class="d-inline"
        onsubmit="return confirm('Delete this student?');"
    >
        <input
            type="hidden"
            name="_token"
            value="{{ csrf_token() }}"
        >

        <input
            type="hidden"
            name="_method"
            value="DELETE"
        >

        <button
            type="submit"
            class="btn btn-sm btn-danger"
        >
            Delete
        </button>

    </form>

</td>
            </tr>
        `;
    });

    return studentTableRows;
}
function updateStudentPagination(
    currentStudentPage,
    lastStudentPage
)
{
    const previousButton =
        document.querySelector(
            '#student-previous'
        );

    const nextButton =
        document.querySelector(
            '#student-next'
        );

    const pageLabel =
        document.querySelector(
            '#student-page'
        );

    previousButton.disabled =
        currentStudentPage === 1;

    nextButton.disabled =
        currentStudentPage === lastStudentPage;

    pageLabel.textContent =
        `Page ${currentStudentPage}`;
}
async function loadStudents(page = 1)
{
    try
    {
        if (studentController)
        {
            studentController.abort();
        }

        studentController =
            new AbortController();

        const search =
            document.querySelector(
                '#student-search'
            ).value;

        const params =
            new URLSearchParams({
                search: search,
                page: page
            });

        const response =
            await fetch(
                `/students/data?${params}`,
                {
                    signal:
                        studentController.signal
                }
            );

        if (!response.ok)
        {
            throw new Error(
                'Failed to load students.'
            );
        }

        const data =
            await response.json();

        currentStudentPage =
            data.current_page;

        lastStudentPage =
            data.last_page;

        document.querySelector(
            '#student-table-body'
        ).innerHTML =
            renderStudents(data);

        updateStudentPagination(
            currentStudentPage,
            lastStudentPage
        );
    }
    catch(error)
    {
        if (
            error.name ===
            'AbortError'
        )
        {
            return;
        }

        console.error(error);

        document.querySelector(
            '#student-table-body'
        ).innerHTML =
        `
            <tr>
                <td colspan="6">
                    Failed to load students.
                </td>
            </tr>
        `;
    }
}
document.querySelector('#student-next').addEventListener('click',
        function ()
        {
            if (
                currentStudentPage
                <
                lastStudentPage
            )
            {
                loadStudents(
                    currentStudentPage + 1
                );
            }
        }
    );
    document
    .querySelector('#student-previous')
    .addEventListener(
        'click',
        function ()
        {
            if (
                currentStudentPage > 1
            )
            {
                loadStudents(
                    currentStudentPage - 1
                );
            }
        }
    );
    document.addEventListener(
    'DOMContentLoaded',
    function ()
    {
        loadStudents(1);
    }
);
document
    .querySelector('#student-search')
    .addEventListener(
        'input',
        function ()
        {
            clearTimeout(
                studentSearchTimeout
            );

            studentSearchTimeout =
                setTimeout(() => {

                    loadStudents(1);

                }, 500);
        }
    );
</script>
@endsection
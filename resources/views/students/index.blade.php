@extends('layouts.app')

@section('title', 'Students')

@section('content')

<!-- Page Heading -->
<div style="
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
    gap:15px;
    flex-wrap:wrap;
">

    <h1 style="
        font-size:30px;
        font-weight:700;
        color:#1f2937;
    ">
        Students
    </h1>

    <a href="{{ route('students.create') }}"
       style="
            background:#2563eb;
            color:white;
            padding:12px 20px;
            border-radius:8px;
            text-decoration:none;
            font-weight:600;
       ">
        + Add Student
    </a>

</div>


<!-- Search -->
<div style="margin-bottom:20px;">

    <input
        type="search"
        id="student-search"
        placeholder="Search students..."
        style="
            width:100%;
            padding:12px;
            border:1px solid #d1d5db;
            border-radius:8px;
            background:white;
        "
    >

</div>


<!-- Student Table Card -->
 <p class="table-scroll-hint">
    ← Swipe left or right to view all student details →
</p>
<div
    class="responsive-table-wrapper"
    tabindex="0"
    role="region"
    aria-label="Scrollable students table"
    style="
        background:white;
        border:1px solid #e5e7eb;
        border-radius:12px;
        padding:20px;
        box-shadow:0 2px 8px rgba(0,0,0,0.05);
        overflow-x:auto;
    "
>

    <table class="responsive-data-table student-data-table">

    

        <thead style="background:#f3f4f6;">

            <tr>
                <th style="padding:14px;text-align:left;">#</th>
                <th style="padding:14px;text-align:left;">Name</th>
                <th style="padding:14px;text-align:left;">Email</th>
                <th style="padding:14px;text-align:left;">Phone</th>
                <th style="padding:14px;text-align:left;">Date of Birth</th>
                <th style="padding:14px;text-align:right;">Actions</th>
            </tr>

        </thead>

        <tbody id="student-table-body">

            <tr>
                <td colspan="6" style="padding:14px;">
                    Students will be loaded...
                </td>
            </tr>

        </tbody>

    </table>

</div>


<!-- Pagination -->
<div id="student-pagination"
     style="
        display:flex;
        align-items:center;
        gap:12px;
        margin-top:20px;
        margin-bottom:30px;
     ">

    <button
        type="button"
        id="student-previous"
        disabled
        style="
            background:#6b7280;
            color:white;
            padding:10px 16px;
            border-radius:6px;
            cursor:pointer;
        ">
        Previous
    </button>

    <span id="student-page">
        Page 1
    </span>

    <button
        type="button"
        id="student-next"
        disabled
        style="
            background:#6b7280;
            color:white;
            padding:10px 16px;
            border-radius:6px;
            cursor:pointer;
        ">
        Next
    </button>

</div>


<script>

// Pagination variables
let currentStudentPage = 1;
let lastStudentPage = 1;

// AbortController
let studentController = null;

// Debouncing timer
let studentSearchTimeout;


// Escape text before inserting it into HTML
function escapeHtml(value) {
    const text = String(value ?? '');

    return text.replace(/[&<>"']/g, character => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
    }[character]));
}


// Render student table
function renderStudents(data) {

    let studentTableRows = '';

    if (data.students.length === 0) {

        return `
            <tr>
                <td colspan="6"
                    style="padding:14px;text-align:center;">
                    No students found.
                </td>
            </tr>
        `;
    }

    data.students.forEach((student, index) => {

        const studentId = Number(student.id);

        const rowNumber =
            (currentStudentPage - 1) * 10 + index + 1;

        let dateOfBirth = '-';

        if (student.date_of_birth) {
            const date = new Date(student.date_of_birth);

            if (!Number.isNaN(date.getTime())) {
                dateOfBirth = date.toLocaleDateString();
            }
        }

        studentTableRows += `
            <tr style="border-bottom:1px solid #e5e7eb;">

                <td style="padding:14px;">
                    ${rowNumber}
                </td>

                <td style="padding:14px;">
                    ${escapeHtml(student.name)}
                </td>

                <td style="padding:14px;">
                    ${escapeHtml(student.email)}
                </td>

                <td style="padding:14px;">
                    ${escapeHtml(student.phone)}
                </td>

                <td style="padding:14px;">
                    ${dateOfBirth}
                </td>

                <td style="padding:14px;text-align:right;">

                    <a href="/students/${studentId}"
                       style="
                            display:inline-block;
                            background:#06b6d4;
                            color:black;
                            padding:8px 12px;
                            border-radius:6px;
                            text-decoration:none;
                            margin-bottom:4px;
                       ">
                        View
                    </a>

                    <a href="/students/${studentId}/edit"
                       style="
                            display:inline-block;
                            background:#facc15;
                            color:black;
                            padding:8px 12px;
                            border-radius:6px;
                            text-decoration:none;
                            margin-bottom:4px;
                       ">
                        Edit
                    </a>

                    <form action="/students/${studentId}"
                          method="POST"
                          style="display:inline;"
                          onsubmit="return confirm('Delete this student?');">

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
                            style="
                                background:#dc2626;
                                color:white;
                                padding:8px 12px;
                                border-radius:6px;
                                cursor:pointer;
                            ">
                            Delete
                        </button>

                    </form>

                </td>

            </tr>
        `;

    });

    return studentTableRows;
}


// Update pagination buttons
function updateStudentPagination() {

    const previousButton =
        document.querySelector('#student-previous');

    const nextButton =
        document.querySelector('#student-next');

    const pageLabel =
        document.querySelector('#student-page');

    previousButton.disabled =
        currentStudentPage <= 1;

    nextButton.disabled =
        currentStudentPage >= lastStudentPage;

    previousButton.style.opacity =
        previousButton.disabled ? '0.5' : '1';

    nextButton.style.opacity =
        nextButton.disabled ? '0.5' : '1';

    pageLabel.textContent =
        `Page ${currentStudentPage} of ${lastStudentPage}`;
}


// Fetch students
async function loadStudents(page = 1) {

    // Cancel previous request
    if (studentController) {
        studentController.abort();
    }

    const controller = new AbortController();

    studentController = controller;

    try {

        const search =
            document.querySelector('#student-search').value;

        const params = new URLSearchParams({
            search: search,
            page: page
        });

        const response = await fetch(
            `/students/data?${params}`,
            {
                signal: controller.signal
            }
        );

        if (!response.ok) {
            throw new Error('Failed to load students.');
        }

        const data = await response.json();

        if (
            !Array.isArray(data.students) ||
            !Number.isFinite(Number(data.current_page)) ||
            !Number.isFinite(Number(data.last_page))
        ) {
            throw new Error('Invalid student data.');
        }

        currentStudentPage =
            Math.max(1, Number(data.current_page));

        lastStudentPage =
            Math.max(1, Number(data.last_page));

        document.querySelector(
            '#student-table-body'
        ).innerHTML = renderStudents(data);

        updateStudentPagination();

    } catch (error) {

        if (error.name === 'AbortError') {
            return;
        }

        console.error(error);

        document.querySelector(
            '#student-table-body'
        ).innerHTML = `
            <tr>
                <td colspan="6"
                    style="padding:14px;text-align:center;color:red;">
                    Failed to load students.
                </td>
            </tr>
        `;

    }
}


// Next page
document.querySelector('#student-next')
    .addEventListener('click', function () {

        if (currentStudentPage < lastStudentPage) {
            loadStudents(currentStudentPage + 1);
        }

    });


// Previous page
document.querySelector('#student-previous')
    .addEventListener('click', function () {

        if (currentStudentPage > 1) {
            loadStudents(currentStudentPage - 1);
        }

    });


// Debounced search
document.querySelector('#student-search')
    .addEventListener('input', function () {

        clearTimeout(studentSearchTimeout);

        studentSearchTimeout = setTimeout(() => {

            loadStudents(1);

        }, 500);

    });


// Load students when page opens
document.addEventListener('DOMContentLoaded', function () {

    loadStudents(1);

});

</script>

@endsection
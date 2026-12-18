@extends('layouts.app')

@section('title', 'Courses')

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
        Courses
    </h1>

    <a href="{{ route('courses.create') }}"
       style="
            background:#2563eb;
            color:white;
            padding:12px 20px;
            border-radius:8px;
            text-decoration:none;
            font-weight:600;
       ">
        + Add Course
    </a>

</div>


<!-- Search Section -->
<div style="margin-bottom:20px;">

    <label
        for="course-search"
        style="
            display:block;
            margin-bottom:8px;
            font-weight:600;
            color:#374151;
        "
    >
        Search Courses
    </label>

    <input
        type="search"
        id="course-search"
        placeholder="Search by course name..."
        style="
            width:100%;
            padding:12px;
            border:1px solid #d1d5db;
            border-radius:8px;
            background:white;
        "
    >

</div>


<!-- Course Table Card -->
 <p class="table-scroll-hint">
    ← Swipe left or right to view all course details →
</p>
<div
    class="responsive-table-wrapper"
    tabindex="0"
    role="region"
    aria-label="Scrollable courses table"
    style="
        background:white;
        border:1px solid #e5e7eb;
        border-radius:12px;
        padding:20px;
        box-shadow:0 2px 8px rgba(0,0,0,0.05);
        overflow-x:auto;
    "
>

    <table class="responsive-data-table course-data-table">

        <thead style="background:#f3f4f6;">

            <tr>
                <th style="padding:14px;text-align:left;">#</th>
                <th style="padding:14px;text-align:left;">Name</th>
                <th style="padding:14px;text-align:left;">Duration</th>
                <th style="padding:14px;text-align:left;">Fee</th>
                <th style="padding:14px;text-align:left;">Difficulty</th>
                <th style="padding:14px;text-align:left;">Status</th>
                <th style="padding:14px;text-align:right;">Actions</th>
            </tr>

        </thead>


        <tbody id="course-results">

            @forelse($courses as $course)

                <tr style="border-bottom:1px solid #e5e7eb;">

                    <td style="padding:14px;">
                        {{ $loop->iteration }}
                    </td>

                    <td style="padding:14px;">
                        {{ $course->name }}
                    </td>

                    <td style="padding:14px;">
                        {{ $course->duration }} weeks
                    </td>

                    <td style="padding:14px;">
                        $ {{ number_format($course->fee, 2) }}
                    </td>

                    <td style="padding:14px;">
                        {{ $course->difficulty }}
                    </td>

                    <td style="padding:14px;">
                        {{ $course->is_active ? 'Active' : 'Inactive' }}
                    </td>

                    <td style="padding:14px;text-align:right;">

                        <a
                            href="{{ route('courses.show', $course) }}"
                            style="
                                display:inline-block;
                                background:#06b6d4;
                                color:black;
                                padding:8px 12px;
                                border-radius:6px;
                                text-decoration:none;
                                margin-bottom:4px;
                            "
                        >
                            View
                        </a>

                        <a
                            href="{{ route('courses.edit', $course) }}"
                            style="
                                display:inline-block;
                                background:#facc15;
                                color:black;
                                padding:8px 12px;
                                border-radius:6px;
                                text-decoration:none;
                                margin-bottom:4px;
                            "
                        >
                            Edit
                        </a>

                        <form
                            action="{{ route('courses.destroy', $course) }}"
                            method="POST"
                            style="display:inline;"
                            onsubmit="return confirm('Delete this course?');"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                style="
                                    background:#dc2626;
                                    color:white;
                                    padding:8px 12px;
                                    border-radius:6px;
                                    cursor:pointer;
                                "
                            >
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>
                    <td
                        colspan="7"
                        style="padding:14px;text-align:center;"
                    >
                        No courses yet.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>


<!-- JavaScript: Course Search -->
<script>

const searchInput =
    document.querySelector('#course-search');

const courseResults =
    document.querySelector('#course-results');

let searchTimeout;

let searchController = null;


// Escape course text before inserting into HTML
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


// Render Course Rows
function renderCourses(courses) {

    if (courses.length === 0) {

        return `
            <tr>
                <td colspan="7"
                    style="padding:14px;text-align:center;">
                    No courses found.
                </td>
            </tr>
        `;

    }

    let html = '';

    courses.forEach((course, index) => {

        const courseId = Number(course.id);

        html += `
            <tr style="border-bottom:1px solid #e5e7eb;">

                <td style="padding:14px;">
                    ${index + 1}
                </td>

                <td style="padding:14px;">
                    ${escapeHtml(course.name)}
                </td>

                <td style="padding:14px;">
                    ${escapeHtml(course.duration)} weeks
                </td>

                <td style="padding:14px;">
                    $ ${Number(course.fee).toFixed(2)}
                </td>

                <td style="padding:14px;">
                    ${escapeHtml(course.difficulty)}
                </td>

                <td style="padding:14px;">
                    ${course.is_active ? 'Active' : 'Inactive'}
                </td>

                <td style="padding:14px;text-align:right;">

                    <a
                        href="/courses/${courseId}"
                        style="
                            display:inline-block;
                            background:#06b6d4;
                            color:black;
                            padding:8px 12px;
                            border-radius:6px;
                            text-decoration:none;
                            margin-bottom:4px;
                        "
                    >
                        View
                    </a>

                    <a
                        href="/courses/${courseId}/edit"
                        style="
                            display:inline-block;
                            background:#facc15;
                            color:black;
                            padding:8px 12px;
                            border-radius:6px;
                            text-decoration:none;
                            margin-bottom:4px;
                        "
                    >
                        Edit
                    </a>

                    <form
                        action="/courses/${courseId}"
                        method="POST"
                        style="display:inline;"
                        onsubmit="return confirm('Delete this course?');"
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
                            style="
                                background:#dc2626;
                                color:white;
                                padding:8px 12px;
                                border-radius:6px;
                                cursor:pointer;
                            "
                        >
                            Delete
                        </button>

                    </form>

                </td>

            </tr>
        `;

    });

    return html;

}


// Fetch Course Search
async function searchCourses(search) {

    if (searchController) {
        searchController.abort();
    }

    const controller = new AbortController();

    searchController = controller;

    try {

        const params = new URLSearchParams({
            search: search
        });

        const response = await fetch(
            `/courses/search?${params}`,
            {
                signal: controller.signal
            }
        );

        if (!response.ok) {
            throw new Error('Failed to search courses.');
        }

        const courses = await response.json();

        if (!Array.isArray(courses)) {
            throw new Error('Invalid course data.');
        }

        courseResults.innerHTML =
            renderCourses(courses);

    }

    catch(error) {

        if (error.name === 'AbortError') {
            return;
        }

        console.error(error);

        courseResults.innerHTML = `
            <tr>
                <td colspan="7"
                    style="
                        padding:14px;
                        text-align:center;
                        color:#dc2626;
                    "
                >
                    Failed to load courses.
                </td>
            </tr>
        `;

    }

}


// Debounced Search
searchInput.addEventListener('input', function () {

    clearTimeout(searchTimeout);

    const search = this.value;

    searchTimeout = setTimeout(() => {

        searchCourses(search);

    }, 500);

});

</script>

@endsection
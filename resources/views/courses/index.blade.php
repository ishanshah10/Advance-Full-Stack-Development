@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Courses</h1>

    <a href="{{ route('courses.create') }}"
       class="btn btn-primary">
        + Add Course
    </a>
</div>

<div class="mb-3">
    <label for="course-search" class="form-label">
        Search Courses
    </label>

    <input
        type="search"
        id="course-search"
        class="form-control"
        placeholder="Search by course name..."
    >
</div>

<div class="table-responsive">

    <table class="table table-striped align-middle">

        <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Duration</th>
            <th>Fee</th>
            <th>Difficulty</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
        </tr>
        </thead>

        <tbody id="course-results">

        @forelse($courses as $course)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $course->name }}</td>

                <td>{{ $course->duration }} weeks</td>

                <td>$ {{ number_format($course->fee, 2) }}</td>

                <td>{{ $course->difficulty }}</td>

                <td>
                    {{ $course->is_active ? 'Active' : 'Inactive' }}
                </td>

                <td class="text-end">

                    <a href="{{ route('courses.show', $course) }}"
                       class="btn btn-sm btn-info">
                        View
                    </a>

                    <a href="{{ route('courses.edit', $course) }}"
                       class="btn btn-sm btn-warning">
                        Edit
                    </a>

                    <form
                        action="{{ route('courses.destroy', $course) }}"
                        method="POST"
                        class="d-inline"
                    >
                        @csrf
                        @method('DELETE')

                        <button class="btn btn-sm btn-danger">
                            Delete
                        </button>

                    </form>

                </td>

            </tr>

        @empty

            <tr>
                <td colspan="7" class="text-center">
                    No courses yet.
                </td>
            </tr>

        @endforelse

        </tbody>

    </table>

</div>
<script>

const searchInput =
    document.querySelector('#course-search');

const courseResults =
    document.querySelector('#course-results');

let searchTimeout;

let searchController = null;

async function searchCourses(search)
{
    try
    {
        if (searchController) {
            searchController.abort();
        }

        searchController =
            new AbortController();

        const params =
            new URLSearchParams({
                search: search
            });

        const response =
            await fetch(
                `/courses/search?${params}`,
                {
                    signal:
                        searchController.signal
                }
            );

        const courses =
            await response.json();

        if (courses.length === 0) {
            courseResults.innerHTML = `
                <tr>
                    <td colspan="7">
                        No courses found.
                    </td>
                </tr>
            `;

            return;
        }

        let html = '';

        courses.forEach((course, index) => {

            html += `
                <tr>
                    <td>${index + 1}</td>
                    <td>${course.name}</td>
                    <td>${course.duration} weeks</td>
                    <td>$ ${Number(course.fee).toFixed(2)}</td>
                    <td>${course.difficulty}</td>
                    <td>${course.is_active ? 'Active' : 'Inactive'}</td>
                    <td>
                        <a href="/courses/${course.id}"
                            class="btn btn-sm btn-info">
                            View
                        </a>
                    </td>
                </tr>
            `;
        });

        courseResults.innerHTML = html;
    }
    catch(error)
    {
        if (error.name === 'AbortError')
        {
            return;
        }

        console.error(error);
    }
}



searchInput.addEventListener(
    'input',
    function ()
    {
        clearTimeout(searchTimeout);

        searchTimeout = setTimeout(() => {

            searchCourses(
                this.value
            );

        }, 500);
    }
);

</script>

@endsection
@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')

<h1
    style="
        font-size:36px;
        font-weight:bold;
        color:#1f2937;
        margin-bottom:20px;
    "
>
    Edit Course
</h1>

<div
    style="
        background:white;
        border:1px solid #e5e7eb;
        border-radius:12px;
        padding:24px;
        box-shadow:0 2px 8px rgba(0,0,0,0.05);
        max-width:900px;
    "
>

    <form
        action="{{ route('courses.update', $course) }}"
        method="POST"
    >

        @method('PUT')

        @include('courses._form')

    </form>

</div>

@endsection
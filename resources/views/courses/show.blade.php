@extends('layouts.app')

@section('title', $course->name)

@section('content')

<!-- Page Heading -->
<h1
    style="
        font-size:36px;
        font-weight:700;
        color:#1f2937;
        margin-bottom:25px;
    "
>
    {{ $course->name }}
</h1>


<!-- Course Details Card -->
<div
    style="
        background:white;
        border:1px solid #e5e7eb;
        border-radius:12px;
        padding:30px;
        box-shadow:0 2px 8px rgba(0,0,0,0.05);
        max-width:900px;
    "
>

    <h2
        style="
            font-size:22px;
            font-weight:600;
            color:#374151;
            margin-bottom:20px;
        "
    >
        Course Information
    </h2>


    <!-- Description -->
    <div style="
        padding:14px 0;
        border-bottom:1px solid #e5e7eb;
    ">
        <strong style="color:#374151;">Description</strong>

        <p style="margin-top:6px;">
            {{ $course->description }}
        </p>
    </div>


    <!-- Duration -->
    <div style="
        padding:14px 0;
        border-bottom:1px solid #e5e7eb;
    ">
        <strong style="color:#374151;">Duration</strong>

        <p style="margin-top:6px;">
            {{ $course->duration }} weeks
        </p>
    </div>


    <!-- Fee -->
    <div style="
        padding:14px 0;
        border-bottom:1px solid #e5e7eb;
    ">
        <strong style="color:#374151;">Fee</strong>

        <p style="margin-top:6px;">
            $ {{ number_format($course->fee, 2) }}
        </p>
    </div>


    <!-- Difficulty -->
    <div style="
        padding:14px 0;
        border-bottom:1px solid #e5e7eb;
    ">
        <strong style="color:#374151;">Difficulty</strong>

        <p style="margin-top:6px;">
            {{ $course->difficulty }}
        </p>
    </div>


    <!-- Status -->
    <div style="
        padding:14px 0;
        border-bottom:1px solid #e5e7eb;
    ">
        <strong style="color:#374151;">Status</strong>

        <p style="
            margin-top:6px;
            color:{{ $course->is_active ? '#16a34a' : '#dc2626' }};
            font-weight:600;
        ">
            {{ $course->is_active ? 'Active' : 'Inactive' }}
        </p>
    </div>


    <!-- Created Date -->
    <div style="
        padding:14px 0;
        border-bottom:1px solid #e5e7eb;
    ">
        <strong style="color:#374151;">Created</strong>

        <p style="margin-top:6px;">
            {{ $course->created_at->format('d M Y, h:i A') }}
        </p>
    </div>


    <!-- Updated Date -->
    <div style="padding:14px 0;">
        <strong style="color:#374151;">Updated</strong>

        <p style="margin-top:6px;">
            {{ $course->updated_at->format('d M Y, h:i A') }}
        </p>
    </div>


    <!-- Action Buttons -->
    <div
        style="
            display:flex;
            gap:10px;
            margin-top:25px;
            flex-wrap:wrap;
        "
    >

        <a
            href="{{ route('courses.edit', $course) }}"
            style="
                background:#facc15;
                color:black;
                padding:12px 24px;
                border-radius:8px;
                text-decoration:none;
                font-weight:600;
            "
        >
            Edit
        </a>

        <a
            href="{{ route('courses.index') }}"
            style="
                background:#6b7280;
                color:white;
                padding:12px 24px;
                border-radius:8px;
                text-decoration:none;
                font-weight:600;
            "
        >
            Back
        </a>

    </div>

</div>

@endsection
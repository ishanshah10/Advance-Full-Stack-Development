@extends('layouts.app')

@section('title', $student->name)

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
    {{ $student->name }}
</h1>


<!-- Student Details Card -->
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
        Student Information
    </h2>

    <!-- Email -->
    <div style="
        padding:14px 0;
        border-bottom:1px solid #e5e7eb;
    ">
        <strong style="color:#374151;">Email</strong>

        <p style="margin-top:6px;">
            {{ $student->email }}
        </p>
    </div>


    <!-- Phone -->
    <div style="
        padding:14px 0;
        border-bottom:1px solid #e5e7eb;
    ">
        <strong style="color:#374151;">Phone</strong>

        <p style="margin-top:6px;">
            {{ $student->phone }}
        </p>
    </div>


    <!-- Address -->
    <div style="
        padding:14px 0;
        border-bottom:1px solid #e5e7eb;
    ">
        <strong style="color:#374151;">Address</strong>

        <p style="margin-top:6px;">
            {{ $student->address }}
        </p>
    </div>


    <!-- Date of Birth -->
    <div style="
        padding:14px 0;
        border-bottom:1px solid #e5e7eb;
    ">
        <strong style="color:#374151;">Date of Birth</strong>

        <p style="margin-top:6px;">
            {{ $student->date_of_birth->format('d M Y') }}
        </p>
    </div>


    <!-- Created Date -->
    <div style="
        padding:14px 0;
        border-bottom:1px solid #e5e7eb;
    ">
        <strong style="color:#374151;">Created</strong>

        <p style="margin-top:6px;">
            {{ $student->created_at->format('d M Y, h:i A') }}
        </p>
    </div>


    <!-- Updated Date -->
    <div style="padding:14px 0;">
        <strong style="color:#374151;">Updated</strong>

        <p style="margin-top:6px;">
            {{ $student->updated_at->format('d M Y, h:i A') }}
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
            href="{{ route('students.edit', $student) }}"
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
            href="{{ route('students.index') }}"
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
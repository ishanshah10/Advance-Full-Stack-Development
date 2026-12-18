@extends('layouts.app')

@section('title', 'Add Student')

@section('content')

<h1
    style="
        font-size:36px;
        font-weight:bold;
        margin-bottom:20px;
    "
>
    Add Student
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
        action="{{ route('students.store') }}"
        method="POST"
    >
        @include('students._form')
    </form>
</div>

@endsection
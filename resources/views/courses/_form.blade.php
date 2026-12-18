@csrf

<!-- Course Name -->
<div style="margin-bottom:20px;">

    <label for="name"
        style="
            display:block;
            margin-bottom:8px;
            font-weight:600;
            color:#374151;
        ">
        Course Name
    </label>

    <input
        type="text"
        id="name"
        name="name"
        value="{{ old('name', $course->name ?? '') }}"
        style="
            width:100%;
            padding:12px;
            border:1px solid #d1d5db;
            border-radius:8px;
            background:white;
        "
    >

    @error('name')
        <div style="color:#dc2626;margin-top:6px;">
            {{ $message }}
        </div>
    @enderror

</div>


<!-- Description -->
<div style="margin-bottom:20px;">

    <label for="description"
        style="
            display:block;
            margin-bottom:8px;
            font-weight:600;
            color:#374151;
        ">
        Description
    </label>

    <textarea
        id="description"
        name="description"
        rows="3"
        style="
            width:100%;
            padding:12px;
            border:1px solid #d1d5db;
            border-radius:8px;
            background:white;
            resize:vertical;
        "
    >{{ old('description', $course->description ?? '') }}</textarea>

    @error('description')
        <div style="color:#dc2626;margin-top:6px;">
            {{ $message }}
        </div>
    @enderror

</div>


<!-- Duration, Fee and Difficulty -->
<div style="
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:20px;
    margin-bottom:20px;
">

    <!-- Duration -->
    <div>

        <label for="duration"
            style="
                display:block;
                margin-bottom:8px;
                font-weight:600;
                color:#374151;
            ">
            Duration (Weeks)
        </label>

        <input
            type="number"
            id="duration"
            name="duration"
            min="1"
            value="{{ old('duration', $course->duration ?? '') }}"
            style="
                width:100%;
                padding:12px;
                border:1px solid #d1d5db;
                border-radius:8px;
                background:white;
            "
        >

        @error('duration')
            <div style="color:#dc2626;margin-top:6px;">
                {{ $message }}
            </div>
        @enderror

    </div>


    <!-- Fee -->
    <div>

        <label for="fee"
            style="
                display:block;
                margin-bottom:8px;
                font-weight:600;
                color:#374151;
            ">
            Fee
        </label>

        <input
            type="number"
            id="fee"
            name="fee"
            step="0.01"
            min="0"
            value="{{ old('fee', $course->fee ?? '') }}"
            style="
                width:100%;
                padding:12px;
                border:1px solid #d1d5db;
                border-radius:8px;
                background:white;
            "
        >

        @error('fee')
            <div style="color:#dc2626;margin-top:6px;">
                {{ $message }}
            </div>
        @enderror

    </div>


    <!-- Difficulty -->
    <div>

        <label for="difficulty"
            style="
                display:block;
                margin-bottom:8px;
                font-weight:600;
                color:#374151;
            ">
            Difficulty
        </label>

        <select
            id="difficulty"
            name="difficulty"
            style="
                width:100%;
                padding:12px;
                border:1px solid #d1d5db;
                border-radius:8px;
                background:white;
            "
        >

            <option value="">-- Select Difficulty --</option>

            @foreach(['Easy', 'Medium', 'Hard'] as $level)

                <option
                    value="{{ $level }}"
                    @selected(old('difficulty', $course->difficulty ?? '') === $level)
                >
                    {{ $level }}
                </option>

            @endforeach

        </select>

        @error('difficulty')
            <div style="color:#dc2626;margin-top:6px;">
                {{ $message }}
            </div>
        @enderror

    </div>

</div>


<!-- Active Course Checkbox -->
<div style="
    display:flex;
    align-items:center;
    gap:10px;
    margin-bottom:25px;
">

    <input
        type="checkbox"
        id="is_active"
        name="is_active"
        value="1"
        @checked(old('is_active', $course->is_active ?? true))
        style="
            width:18px;
            height:18px;
            cursor:pointer;
        "
    >

    <label for="is_active"
        style="
            font-weight:500;
            color:#374151;
            cursor:pointer;
        ">
        Active Course
    </label>

</div>


<!-- Buttons -->
<div style="
    display:flex;
    align-items:center;
    gap:10px;
    flex-wrap:wrap;
">

    <button
        type="submit"
        style="
            background:#2563eb;
            color:white;
            padding:12px 24px;
            border:none;
            border-radius:8px;
            font-weight:600;
            cursor:pointer;
        "
    >
        Save
    </button>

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
        Cancel
    </a>

</div>
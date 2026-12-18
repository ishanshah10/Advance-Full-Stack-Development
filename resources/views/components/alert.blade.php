@if(session('success'))

    <div
        style="
            background:#dcfce7;
            color:#166534;
            border:1px solid #86efac;
            padding:16px;
            border-radius:10px;
            margin-bottom:20px;
            font-weight:500;
        "
    >
        {{ session('success') }}
    </div>

@endif
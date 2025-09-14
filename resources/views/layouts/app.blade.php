<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" integrity="sha384-nU14brUcp6StFntEOOEBvcJm4huWjB0OcIeQ3fltAfSmuZFrkAif0T+UtNGlKKQv" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    
    {{-- Animate.css for animations --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    {{-- Bootstrap Icons for visual flair --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <title>مقايسات الدفعة الاولى</title>
    <style>
        body {
            background-color: #f0f2f5; /* Slightly darker background */
            font-family: 'Cairo', sans-serif;
        }
        .bg-custom-blue {
            background-color: #00AEEF;
            color: white;
        }
        .text-primary {
            color: #00AEEF !important;
        }
        .text-secondary {
            color: #6c757d !important;
        }
        .card-link {
            color: #333;
            text-decoration: none;
            transition: background-color 0.2s, transform 0.2s;
            padding: 1rem 1.25rem; /* More padding for better touch targets */
        }
        .card-link:hover {
            background-color: #e9ecef; /* Lighter hover */
            transform: translateX(5px); /* Slight slide on hover */
        }
        .card {
            border-radius: 0.75rem; /* Rounded corners for cards */
            overflow: hidden; /* Ensures content stays within rounded corners */
        }
        .card-header {
            border-bottom: none; /* Remove default border */
            padding: 1.25rem 1.5rem; /* More padding */
            font-size: 1.15rem; /* Slightly larger header font */
        }
        .hover-lift {
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        }
        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 1rem 3rem rgba(0,0,0,.175) !important; /* Enhanced shadow on hover */
        }
        /* Custom animation delays */
        .animate__delay-0-1s { animation-delay: 0.1s; }
        .animate__delay-0-2s { animation-delay: 0.2s; }
        .animate__delay-0-3s { animation-delay: 0.3s; }
        .animate__delay-0-4s { animation-delay: 0.4s; }

        /* Custom styles for sidebar */
        .sidebar {
            background-color: white;
            border-radius: 0.75rem;
            padding: 1rem 0;
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,.1);
        }
        .sidebar .list-group-item {
            border: none;
            border-radius: 0;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            color: #333;
            transition: background-color 0.2s, color 0.2s;
        }
        .sidebar .list-group-item:hover {
            background-color: #e9ecef;
            color: #00AEEF;
        }
        .sidebar .list-group-item.active {
            background-color: #00AEEF;
            color: white;
            font-weight: bold;
        }
        .sidebar .list-group-item.active i {
            color: white;
        }
        .sidebar .list-group-item i {
            margin-left: 0.75rem;
            color: #00AEEF;
        }

        /* Top Bar Styling */
        .top-navbar {
            background-color: #fff;
            padding: 1rem 1.5rem;
            border-radius: 0.75rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .top-navbar .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: #00AEEF;
        }
        .top-navbar .search-bar {
            flex-grow: 1;
            margin: 0 2rem;
        }
        .top-navbar .search-bar input {
            border-radius: 0.5rem;
            border: 1px solid #dee2e6;
            padding: 0.5rem 1rem;
            width: 100%;
        }
        .top-navbar .user-info {
            display: flex;
            align-items: center;
        }
        .top-navbar .user-info .notification-icon {
            font-size: 1.5rem;
            color: #6c757d;
            margin-left: 1rem;
        }
        .top-navbar .user-info .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #00AEEF;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container-fluid p-3">
        {{-- Top Navigation Bar --}}
        <div class="top-navbar">
            <div class="logo">Super Admin</div>
            <div class="search-bar">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="إبحث / تصفح...">
                    <button class="btn btn-outline-secondary" type="button"><i class="bi bi-search"></i></button>
                </div>
            </div>
            <div class="user-info">
                <i class="bi bi-bell notification-icon"></i>
                <div class="user-avatar">U</div>
            </div>
        </div>

        <div class="row g-3"> {{-- Use g-3 for consistent gutter --}}
            {{-- Right Sidebar --}}
            <div class="col-md-3">
                <div class="sidebar">
                    <div class="list-group list-group-flush">
                        
                        {{-- New/Updated Menu Items --}}
                        <a href="{{ route('projects.view') }}" class="list-group-item list-group-item-action d-flex align-items-center {{ Request::routeIs('projects.view') ? 'active' : '' }}">
                            <i class="bi bi-folder-open"></i> نسبة الانجاز
                        </a>
                        <a href="{{ route('projects.compare') }}" class="list-group-item list-group-item-action d-flex align-items-center {{ Request::routeIs('projects.compare') ? 'active' : '' }}">
                            <i class="bi bi-columns-gap"></i> المقارنات
                        </a>
                        <a href="{{ route('projects.report') }}" class="list-group-item list-group-item-action d-flex align-items-center {{ Request::routeIs('projects.report') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-bar-graph"></i> تقرير المشروع
                        </a>
                    </div>
                </div>
            </div>

            {{-- Main Content Area --}}
            <div class="col-md-9">
                <main class="card p-4 shadow-sm h-100">
                    @yield('content')
                </main>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>
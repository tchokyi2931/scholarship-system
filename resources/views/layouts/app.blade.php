<!DOCTYPE html>
<html>
<head>
    <title>Scholarship System</title>

    <!-- Bootstrap CSS -->
    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
        rel="stylesheet"
    >
</head>

<body class="bg-light">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">

            <!-- LEFT: Brand -->
            <a class="navbar-brand fw-bold" href="{{ route('scholarships.index') }}">
                🎓 Scholarship System
            </a>

            <!-- Mobile Toggle Button -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- RIGHT MENU ITEMS -->
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">

                    <!-- Dashboard -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-bold' : '' }}" 
                           href="{{ route('dashboard') }}">
                            Dashboard
                        </a>
                    </li>

                    <!-- Students -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('students.*') ? 'active fw-bold' : '' }}" 
                           href="{{ route('students.index') }}">
                            Students
                        </a>
                    </li>

                    <!-- Scholarships -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('scholarships.*') ? 'active fw-bold' : '' }}" 
                           href="{{ route('scholarships.index') }}">
                            Scholarships
                        </a>
                    </li>

                </ul>
            </div>

        </div>
    </nav>

    <!-- PAGE CONTENT -->
    <div class="container">
        @yield('content')
    </div>

    <!-- Bootstrap JS -->
    <script 
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

</body>
</html>

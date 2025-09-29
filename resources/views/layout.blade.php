<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My App - @yield('title')</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <!-- Bootstrap Icons CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <nav id="sidebar">
            <h4 class="p-3">My App</h4>
            <a href="/hello"><i class="bi bi-house-door"></i> Dashboard</a>
            <a href="/about"><i class="bi bi-info-circle"></i> About</a>
            <a href="/tasks"><i class="bi bi-list-task"></i> Tasks</a>
            
        </nav>

        <!-- Page Content -->
        <div id="content" class="flex-grow-1">
            <button id="toggleBtn" class="btn mb-3">
                <i id="toggleIcon" class="bi bi-list"></i>
            </button>

            <header>
                <h2>@yield('title')</h2>
                <hr>
            </header>

            <main>
                @yield('content')
            </main>

            <footer class="mt-4">
                <hr>
                <p>&copy; 2025 My App</p>
            </footer>
        </div>
    </div>

    <!-- Bootstrap JS + Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

   <script>
    const toggleBtn = document.getElementById('toggleBtn');
    const toggleIcon = document.getElementById('toggleIcon');
    const sidebar = document.getElementById('sidebar');

    toggleBtn.addEventListener('click', () => {
        sidebar.classList.toggle('collapsed-sidebar');

        // Switch icon between ☰ and ✖
        if (sidebar.classList.contains('collapsed-sidebar')) {
            toggleIcon.classList.remove('bi-x');
            toggleIcon.classList.add('bi-list');
        } else {
            toggleIcon.classList.remove('bi-list');
            toggleIcon.classList.add('bi-x');
        }
    });
</script>


</body>
</html>

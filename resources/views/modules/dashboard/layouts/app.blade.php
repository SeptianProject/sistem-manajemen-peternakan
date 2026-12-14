<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - LivestockID</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/client-dashboard.css') }}">
</head>

<body class="client-dashboard">
    <script>
        if (window.localStorage.getItem('livestock-sidebar-collapsed') === 'true') {
            document.body.classList.add('sidebar-collapsed');
        }
    </script>

    @include('modules.dashboard.layouts.sidebar')

    <main class="dashboard-main">
        @include('modules.dashboard.layouts.topbar')

        <div class="dashboard-content">
            @yield('content')
        </div>
    </main>

    <script>
        const sidebarToggle = document.getElementById('dashboard-sidebar-toggle');
        const syncSidebarToggle = (isCollapsed) => {
            const label = isCollapsed ? 'Buka sidebar' : 'Ciutkan sidebar';

            sidebarToggle.setAttribute('aria-expanded', String(!isCollapsed));
            sidebarToggle.setAttribute('aria-label', label);
            sidebarToggle.setAttribute('title', label);
            sidebarToggle.querySelector('i').className = isCollapsed
                ? 'bi bi-layout-sidebar'
                : 'bi bi-layout-sidebar-inset';
        };

        syncSidebarToggle(document.body.classList.contains('sidebar-collapsed'));

        sidebarToggle.addEventListener('click', () => {
            const isCollapsed = document.body.classList.toggle('sidebar-collapsed');

            window.localStorage.setItem('livestock-sidebar-collapsed', String(isCollapsed));
            syncSidebarToggle(isCollapsed);
        });
    </script>
</body>

</html>

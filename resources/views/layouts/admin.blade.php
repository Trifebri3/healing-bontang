<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Eco-Tourism Bontang</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <style>
        :root {
            --sidebar-width: 260px;
            --admin-bg: #f8fafc;
            --dark-sidebar: #0f172a;
            --accent-green: #10b981;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background-color: var(--admin-bg); display: flex; min-height: 100vh; overflow-x: hidden; }

        /* Sidebar Style */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--dark-sidebar);
            color: white;
            height: 100vh;
            position: fixed;
            transition: 0.3s ease;
            z-index: 1000;
        }

        .sidebar-header {
            padding: 30px 25px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .nav-links { list-style: none; padding: 20px 15px; }
        .nav-links li { margin-bottom: 8px; }
        .nav-links a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            padding: 12px 15px;
            display: flex;
            align-items: center;
            border-radius: 8px;
            transition: 0.2s;
        }
        .nav-links a:hover, .nav-links a.active {
            background: rgba(255,255,255,0.1);
            color: white;
        }

        /* Main Content */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            display: flex;
            flex-direction: column;
            transition: 0.3s ease;
        }

        /* Mobile Adjustments */
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.active { transform: translateX(0); }
            .main-wrapper { margin-left: 0; width: 100%; }
        }
    </style>
</head>
<body>

    <!-- Sidebar Included -->
    @include('admin.layouts.sidebar')

    <div class="main-wrapper">
        <!-- Header Included -->
        @include('admin.layouts.header')

        <main style="padding: 30px; flex: 1;">
            @yield('admin_content')
        </main>

        <!-- Footer Included -->
        @include('admin.layouts.footer')
    </div>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('active');
        }
        AOS.init();
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #1e293b, #0f172a);
            color: white;
            display: flex;
            flex-direction: column;
            padding: 20px;
        }

        .sidebar a {
            color: #e2e8f0;
            text-decoration: none;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #334155;
            color: #ffffff;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 10px 15px;
            border-radius: 8px;
            transition: all 0.2s ease-in-out;
        }

        .nav-link i {
            margin-right: 10px;
            font-size: 1.1rem;
        }

        /* Konten */
        .content {
            flex-grow: 1;
            background-color: #f8fafc;
            padding: 30px;
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar shadow-lg">
        <h2 class="text-2xl font-bold text-center mb-6 tracking-wide border-b border-gray-500 pb-2">
            <i class="bi bi-speedometer2 me-2"></i>Dashboard
        </h2>

        <ul class="nav flex-column space-y-1">

            <li>
                <a href="{{ route('dashboard') }}"
                    class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-house-door"></i> Beranda
                </a>
            </li>

            <li>
                <a href="{{ route('mahasiswa.index') }}"
                    class="nav-link {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}">
                    <i class="bi bi-person-lines-fill"></i> Data Mahasiswa
                </a>
            </li>

            <li>
                <a href="{{ route('dosen.index') }}"
                    class="nav-link {{ request()->routeIs('dosen.*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge"></i> Data Dosen
                </a>
            </li>

            <li>
                <a href="{{ route('dummy.mahasiswa') }}"
                    class="nav-link {{ request()->routeIs('dummy.mahasiswa') ? 'active' : '' }}">
                    <i class="bi bi-database"></i> Dummy Mahasiswa
                </a>
            </li>

            <li>
                <a href="{{ route('dummy.dosen') }}"
                    class="nav-link {{ request()->routeIs('dummy.dosen') ? 'active' : '' }}">
                    <i class="bi bi-database-fill"></i> Dummy Dosen
                </a>
            </li>

        </ul>
    </div>

    <!-- Konten Utama -->
    <div class="content">
        <div class="bg-white shadow rounded-lg p-4">
            @yield('content')
        </div>
    </div>

</body>

</html>
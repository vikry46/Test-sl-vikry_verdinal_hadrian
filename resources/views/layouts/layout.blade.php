<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Pegawai</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            display: flex;
        }
        .sidebar {
            width: 220px;
            background-color: #343a40;
            color: white;
        }
        .sidebar .nav-link {
            color: #bbb;
        }
        .sidebar .nav-link.active,
        .sidebar .nav-link:hover {
            background-color: #495057;
            color: #fff;
        }
        .content {
            flex: 1;
            padding: 20px;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column p-3">
        <h4 class="text-white mb-4">Data Pegawai</h4>
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="/jabatan" class="nav-link {{ Request::is('jabatan*') ? 'active' : '' }}">
                    Jabatan
                </a>
            </li>
            <li class="nav-item">
                <a href="/departemen" class="nav-link {{ Request::is('departemen*') ? 'active' : '' }}">
                    Departemen
                </a>
            </li>
            <li class="nav-item">
                <a href="/pegawai" class="nav-link {{ Request::is('pegawai*') ? 'active' : '' }}">
                    Pegawai
                </a>
            </li>
            <li class="nav-item">
                <a href="/absensi" class="nav-link {{ Request::is('absensi*') ? 'active' : '' }}">
                    Absensi
                </a>
            </li>
            <li class="nav-item">
                <a href="/gaji" class="nav-link {{ Request::is('gaji*') ? 'active' : '' }}">
                    Gaji
                </a>
            </li>
        </ul>
    </div>

    <!-- Content -->
    <div class="content">
        @yield('content')
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

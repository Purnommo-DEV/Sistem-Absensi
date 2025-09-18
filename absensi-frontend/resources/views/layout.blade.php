<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Absensi - Frontend</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Tailwind -->
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <!-- DataTables -->
  <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
  <!-- FontAwesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

  <script>window.backendUrl = "{{ env('BACKEND_URL') }}";</script>
  
  <style>
    body {
      background: #f8fafc;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .navbar {
      background: linear-gradient(90deg, #2563eb, #1e3a8a);
      box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }
    .nav-link {
      font-weight: 500;
      transition: color 0.3s ease;
    }
    .nav-link:hover {
      color: #facc15 !important;
    }
    .card {
      border-radius: 1rem;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    footer {
      background: #1e293b;
      color: #94a3b8;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark mb-4">
    <div class="container">
      <a class="navbar-brand font-bold text-lg tracking-wide" href="{{ url('/') }}">
        <i class="fa-solid fa-fingerprint me-2"></i>Sistem Absensi
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarMenu">
        <ul class="navbar-nav ms-auto gap-2">
          <li class="nav-item">
            <a class="nav-link" href="{{ route('employees.index') }}">
              <i class="fa-solid fa-users me-1"></i>Karyawan
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('departments.index') }}">
              <i class="fa-solid fa-building me-1"></i>Departemen
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('attendance.index') }}">
              <i class="fa-solid fa-calendar-check me-1"></i>Absensi
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('logs.index') }}">
              <i class="fa-solid fa-clock me-1"></i>Log
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Content -->
  <main class="container mb-5">
    @yield('content')
  </main>

  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  @stack('scripts')
</body>
</html>

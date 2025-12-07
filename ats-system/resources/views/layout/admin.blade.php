<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
     <style>
          body {
              font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
              background-color:white;
--ds-gray-600: ;
          }
          .custom-sidebar {
              background:white;
--ds-gray-600: ;
              color: black;
              min-height: 100vh;
              position: fixed;
              top: 0;
              left: 0;
              width: 250px;
              padding-top: 20px;
              z-index: 1000;
              box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
              transition: width 0.3s ease;
          }
          .custom-sidebar .nav-link,
          .custom-sidebar .dropdown-toggle-sidebar {
              color: black;
              padding: 12px 15px;
              margin-bottom: 5px;
              border-radius: 8px;
              transition: background-color 0.3s ease, padding-left 0.3s ease;
              display: flex;
              align-items: center;
              text-decoration: none;
          }
          .custom-sidebar .nav-link i,
          .custom-sidebar .dropdown-toggle-sidebar i {
              width: 20px;
              text-align: center;
              margin-right: 10px;
          }
          .custom-sidebar .nav-link:hover,
          .custom-sidebar .dropdown-toggle-sidebar:hover {
              background-color: #007867;
              padding-left: 25px;
          }
          .custom-sidebar .nav-link.active,
          .custom-sidebar .dropdown-toggle-sidebar.active {
              background-color: #c8fad6;
          }
          .dropdown-sidebar {
              position: relative;
              margin-bottom: 5px;
          }
          .dropdown-toggle-sidebar {
              cursor: pointer;
              justify-content: space-between;
          }
          .dropdown-menu-sidebar {
              display: none;
              background-color:#c8fad6;
              border-radius: 8px;
              margin-top: 5px;
              padding: 5px 0;
          }
          .dropdown-menu-sidebar.show {
              display: block;
          }
          .dropdown-item-sidebar {
              color: black;
              padding: 8px 15px 8px 45px;
              display: block;
              text-decoration: none;
              transition: background-color 0.3s ease;
          }
          .dropdown-item-sidebar:hover {
              background-color:#007867;
          }
          .dropdown-item-sidebar.active {
              font-weight: bold;
              background-color:#007867;
          }
          .chevron-icon {
              transition: transform 0.3s ease;
          }
          .dropdown-toggle-sidebar.active .chevron-icon {
              transform: rotate(180deg);
          }
          .main-content {
              margin-left: 250px;
              padding: 20px;
              min-height: 100vh;
          }
     </style>
</head>
<body>

<div class="custom-sidebar">
    <div class="text-center pt-3 pb-4">
        <h4>Admin Panel</h4>
    </div>

    <nav class="nav flex-column">

        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i> Dashboard
        </a>
        @if(auth()->check() && (auth()->user()->roles->contains('name', 'Superadmin') || auth()->user()->roles->contains('name', 'Manager')))
        <a href="{{ route('job.index') }}" class="nav-link {{ request()->routeIs('job.index') ? 'active' : '' }}">
            <i class="fas fa-briefcase"></i> Posted Jobs
        </a>
        @endif

        <a href="{{ route('candidate.index') }}" class="nav-link {{ request()->routeIs('candidate.index') ? 'active' : '' }}">
            <i class="fas fa-users"></i> Candidate List
        </a>

        @if(auth()->check() && auth()->user()->roles->contains('name', 'Superadmin'))
        <div class="dropdown-sidebar">
            <a href="#" class="dropdown-toggle-sidebar nav-link" id="configToggle">
                <i class="fas fa-cogs"></i> Configuration
                <span class="chevron-icon">▼</span>
            </a>
            <div class="dropdown-menu-sidebar" id="configMenu">
                <a href="{{ route('users.index') }}" class="dropdown-item-sidebar">
                    <i class="fas fa-user-friends"></i> Manage Users
                </a>
                <a href="{{ route('users.create') }}" class="dropdown-item-sidebar">
                    <i class="fas fa-user-plus"></i> Add User
                </a>
                
                <a href="{{ route('roles.create') }}" class="dropdown-item-sidebar">
                    <i class="fas fa-user-tag"></i> Add Role
                </a>
                
                 <a href="{{ route('permissions.index') }}" class="dropdown-item-sidebar">
                    <i class="fas fa-user-friends"></i> Manage Permissions
                </a>
               
               
            </div>
        </div>
        @endif
        
        <a href="#" class="nav-link logout-btn" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
        <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </nav>
</div>

<div class="main-content">
    <div class="p-4">
        @yield('content')
    </div>
    
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const configToggle = document.getElementById('configToggle');
        if (configToggle) {
            configToggle.addEventListener('click', function (e) {
                e.preventDefault();
                const menu = document.getElementById('configMenu');
                const toggle = this;
                menu.classList.toggle('show');
                toggle.classList.toggle('active');
            });
        }
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

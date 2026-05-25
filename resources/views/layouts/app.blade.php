<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERP Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { width: 260px; height: 100vh; position: fixed; background: white; border-right: 1px solid #eaeaea; display: flex; flex-direction: column; }
        .logo-area { padding: 25px 20px; font-size: 1.4rem; font-weight: bold; color: #2B3674; }
        /* Perbaikan: d-flex diperbaiki menjadi flex */
        .nav-link { color: #A3AED0; padding: 12px 20px; margin: 5px 15px; border-radius: 8px; font-weight: 500; display: flex; align-items: center; }
        .nav-link:hover, .nav-link.active { background-color: #F4F7FE; color: #2B3674; font-weight: bold; }
        .nav-link i { margin-right: 12px; font-size: 1.1rem; }
        .main-content { margin-left: 260px; padding: 40px; }
        .sign-out { margin-top: auto; padding-bottom: 30px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="logo-area d-flex align-items-center justify-content-between">
            <div><i class="fa-solid fa-circle-half-stroke text-dark"></i> ERP</div>
            <i class="fa-solid fa-bars fs-5 text-secondary cursor-pointer"></i>
        </div>
        
        <ul class="nav flex-column mt-3">
            <li class="nav-item">
                <a class="nav-link" href="#"><i class="fa-solid fa-user-group"></i> Users</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('customers*') ? 'active' : '' }}" href="/customers"><i class="fa-solid fa-users"></i> Customers</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('services*') ? 'active' : '' }}" href="/services"><i class="fa-solid fa-cubes"></i> Services</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('subscriptions*') ? 'active' : '' }}" href="/subscriptions"><i class="fa-solid fa-file-invoice-dollar"></i> Subscription</a>
            </li>
        </ul>

        <div class="sign-out">
            <a href="#" class="nav-link text-danger"><i class="fa-solid fa-right-from-bracket"></i> Sign Out</a>
        </div>
    </div>

    <div class="main-content">
        @yield('content') 
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }} - User Management</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <style>
            .hero-section {
                background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
                color: white;
            }
            .feature-card {
                transition: transform 0.3s ease;
                border: none;
                border-left: 4px solid #3b82f6;
            }
            .feature-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 8px 25px rgba(59, 130, 246, 0.15);
            }
            .stats-card {
                background: white;
                border-radius: 10px;
                padding: 20px;
                box-shadow: 0 4px 6px rgba(0,0,0,0.1);
                border-top: 4px solid #3b82f6;
            }
            .user-avatar {
                width: 40px;
                height: 40px;
                border-radius: 50%;
                object-fit: cover;
            }
            .btn-primary {
                background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
                border: none;
            }
            .navbar {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(10px);
            }
        </style>
    </head>
    <body class="bg-light">
        <!-- Simple navigation without routes -->
        <nav class="navbar navbar-expand-lg navbar-light fixed-top shadow-sm">
            <div class="container">
                <a class="navbar-brand fw-bold text-primary" href="#">
                    <i class="fas fa-users me-2"></i>User Management System
                </a>
                {{-- <div class="navbar-nav ms-auto">
                    <a class="nav-link" href="/login">Log in</a>
                    <a class="btn btn-primary ms-2" href="/users">Register</a>
                </div> --}}
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="hero-section py-5 mt-5">
            <div class="container py-5">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <h1 class="display-4 fw-bold mb-4">Modern User Management System</h1>
                        <p class="lead mb-4">Streamline user administration, roles, and permissions with our intuitive user management system.</p>
                        <div class="d-flex gap-3 flex-wrap">
                            <a href="/users/create" class="btn btn-light btn-lg">
                                <i class="fas fa-user-plus me-2"></i>Register
                            </a>
                            <a href="/users" class="btn btn-outline-light btn-lg">
                                <i class="fas fa-users me-2"></i>List
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6 text-center">
                        <img src="https://cdn-icons-png.flaticon.com/512/1001/1001029.png" alt="User Management" class="img-fluid" style="max-width: 400px;">
                    </div>
                </div>
            </div>
        </section>

        <!-- Rest of the content remains the same -->
        <section class="py-5 bg-white">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="fw-bold text-dark">Powered by Dynamic Web</h2>
                    <p class="text-muted">Everything you need to manage your users effectively</p>
                </div>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card feature-card h-100">
                            <div class="card-body p-4">
                                <div class="feature-icon mb-3">
                                    <i class="fas fa-user-cog fa-2x text-primary"></i>
                                </div>
                                <h5 class="card-title">User Management</h5>
                                <p class="card-text text-muted">Create, edit, and manage user accounts with ease.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card feature-card h-100">
                            <div class="card-body p-4">
                                <div class="feature-icon mb-3">
                                    <i class="fas fa-shield-alt fa-2x text-primary"></i>
                                </div>
                                <h5 class="card-title">Role-Based Access</h5>
                                <p class="card-text text-muted">Define roles and permissions to control access.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card feature-card h-100">
                            <div class="card-body p-4">
                                <div class="feature-icon mb-3">
                                    <i class="fas fa-chart-bar fa-2x text-primary"></i>
                                </div>
                                <h5 class="card-title">Analytics & Reports</h5>
                                <p class="card-text text-muted">Track user activity and generate reports.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <footer class="bg-dark text-white py-4">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <h5><i class="fas fa-users me-2"></i>UserManager Pro</h5>
                        <p class="mb-0">Professional user management system.</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p class="mb-0">&copy; 2025 Training-App System. Chad Smith 2025.</p>
                    </div>
                </div>
            </div>
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
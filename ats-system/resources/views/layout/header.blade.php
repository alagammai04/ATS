<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ATS - Job Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bs-primary-rgb: 44, 120, 240; /* A vibrant blue */
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fa; /* A softer, more inviting background */
        }
        .navbar {
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .navbar-brand {
            font-weight: 700;
            letter-spacing: 1px;
            color: #2c78f0 !important;
            transition: all 0.3s ease;
        }
        .navbar-brand:hover {
            color: #1a56c0 !important;
        }
        .nav-link {
            font-weight: 500;
            text-decoration: none;
            position: relative;
            padding: 10px 15px;
            transition: all 0.3s ease;
        }
        .nav-link:hover {
            color: #2c78f0 !important;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            left: 50%;
            bottom: 0;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background-color: #2c78f0;
            transition: all 0.3s ease;
        }
        .nav-link:hover::after {
            width: 70%;
        }
        .hero-section {
            background: linear-gradient(135deg, #1f253d, #3c4c81);
            color: white;
            padding: 80px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
            border-bottom-left-radius: 50px;
            border-bottom-right-radius: 50px;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: -100px;
            left: -100px;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }
        .hero-section h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        .hero-section p {
            font-size: 1.25rem;
            max-width: 600px;
            margin: 0 auto 2rem;
            opacity: 0.8;
        }
        .btn-primary-custom {
            background-color: #2c78f0;
            border-color: #2c78f0;
            padding: 12px 30px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        .btn-primary-custom:hover {
            background-color: #1a56c0;
            border-color: #1a56c0;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        footer {
            background: #212529;
            color: #e9ecef;
            padding: 40px 0;
            margin-top: 80px;
            text-align: center;
        }
        .content-section {
            padding: 60px 0;
        }
    </style>
    @stack('styles') 
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-white fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">ATS Portal</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link text-dark" href="{{ url('/') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link text-dark" href="#">About us</a></li>
                    <li class="nav-item"><a class="nav-link text-dark" href="#">Jobs</a></li>
                    <li class="nav-item"><a class="nav-link text-dark" href="#">career</a></li>
                    <li class="nav-item"><a class="nav-link text-dark" href="#">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main style="margin-top: 60px;">
        <section class="hero-section">
            <div class="container">
                <h1>Your Dream Job Awaits</h1>
                <p>Find the perfect career path that matches your skills and passion. Start your search today!</p>
                <a href="#" class="btn btn-primary-custom">Browse Job Listings</a>
            </div>
        </section>

        <div class="container content-section">
            @yield('content')
        </div>
    </main>

    <footer>
        <div class="container">
            <p class="mb-0">&copy; {{ date('Y') }} **ATS Job Portal**. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts') 
</body>
</html>
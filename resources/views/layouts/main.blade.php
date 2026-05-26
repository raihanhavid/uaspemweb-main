<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Furniture') | Premium Collection</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-light: #fdfbf7;
            --text-light: #2d2d2d;
            --bg-dark: #121212;
            --card-dark: #1e1e1e;
            --accent: #8b5e3c; /* Warna Kayu Premium */
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-light);
            transition: background-color 0.5s ease, color 0.5s ease;
            overflow-x: hidden;
        }

        .display-serif {
            font-family: 'Playfair Display', serif;
        }

        /* Navbar Styling */
        .navbar {
            backdrop-filter: blur(10px);
            background-color: rgba(33, 37, 41, 0.9) !important;
            padding: 1rem 0;
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.5rem;
            letter-spacing: 1px;
        }

        /* Card Styling */
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,.03);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,.08);
        }

        /* Dark Mode Overrides */
        body.dark-mode {
            background-color: var(--bg-dark);
            color: #eaeaea;
        }

        body.dark-mode .card {
            background-color: var(--card-dark);
            color: #eaeaea;
        }

        body.dark-mode .text-muted {
            color: #aaa !important;
        }

        /* Smooth Reveal Animation Class */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
        }

        footer {
            border-top: 1px solid rgba(0,0,0,0.05);
            font-size: 0.9rem;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="/home">Sixseven Furniture<span style="color: var(--accent)">.</span></a>

        <button class="navbar-toggler border-0" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a href="/home" class="nav-link px-3">Home</a></li>
                <li class="nav-item"><a href="/product" class="nav-link px-3">Collection</a></li>
                <li class="nav-item"><a href="/about" class="nav-link px-3">Story</a></li>
                <li class="nav-item"><a href="/contact" class="nav-link px-3">Contact</a></li>

                <div class="d-flex align-items-center ms-lg-4 mt-3 mt-lg-0">
                    <button id="themeToggle" class="btn btn-link text-white text-decoration-none me-3">🌙</button>
                    
                    <form method="POST" action="/logout">
                        @csrf
                        <button class="btn btn-outline-light btn-sm rounded-pill px-4">Logout</button>
                    </form>
                </div>
            </ul>
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer class="bg-dark text-white text-center py-5 mt-5">
    <div class="container">
        <h5 class="display-serif mb-3">Sixseven Furniture</h5>
        <p class="text-muted mb-4">Elevating your living space with artisan craftsmanship.</p>
        <div class="mb-4">
            <small>© {{ date('Y') }} sixseven</small>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>

<script>
    // Register ScrollTrigger
    gsap.registerPlugin(ScrollTrigger);

    // Theme Toggle Logic
    const toggle = document.getElementById('themeToggle');
    const body = document.body;

    if (localStorage.getItem('theme') === 'dark') {
        body.classList.add('dark-mode');
        toggle.innerText = 'darkmode';
    }

    toggle.addEventListener('click', () => {
        body.classList.toggle('dark-mode');
        localStorage.setItem('theme', body.classList.contains('dark-mode') ? 'dark' : 'light');
        toggle.innerText = body.classList.contains('dark-mode') ? 'dark mode' : 'light mode';
    });

    // Global Smooth Reveal Animation
    window.onload = () => {
        gsap.utils.toArray('.reveal').forEach(el => {
            gsap.to(el, {
                scrollTrigger: {
                    trigger: el,
                    start: "top 85%",
                    toggleActions: "play none none none"
                },
                opacity: 1,
                y: 0,
                duration: 1.2,
                ease: "power4.out"
            });
        });
    };
</script>

</body>
</html>
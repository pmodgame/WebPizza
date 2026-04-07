<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AT10 Premium Fruits</title>
    <!-- Use Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,600;1,600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #45b649;
            --primary-dark: #378b3e;
            --accent: #fbc531;
            --bg-color: #f4f9f4;
            --text-dark: #2f3640;
            --text-light: #ffffff;
            --glass-bg: rgba(255, 255, 255, 0.85);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Quicksand', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%);
            color: var(--text-dark);
            overflow-x: hidden;
            position: relative;
            min-height: 100vh;
        }

        /* 
         * OPTIMIZED FALLING FRUITS 
         * Use hardware acceleration (will-change, translate3d) and avoid filter/box-shadow.
         */
        .falling-elements {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            pointer-events: none;
            z-index: 9999;
            overflow: hidden;
            contain: strict; /* Optimize render */
        }

        .leaf {
            position: absolute;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="%2345b649" d="M256 0c0 0-141.4 62.4-230.1 190.5C-62.8 318.5 67.2 462.6 150.2 505.7c22.1 11.5 48.7-2 52.8-26.2 3.6-21.7-10.2-41.9-29.6-51.4-86.8-42.5-121.2-140.2-76-224.2 43.6-81.1 158.6-118 158.6-118s10.3 118 91.4 161.6c19.3 10.4 43 0 46.5-21.7 4-24.2-22.5-38.3-44.5-49.8C256 312 256 256 256 256V0z"/></svg>') no-repeat center center;
            background-size: contain;
            opacity: 0;
            will-change: transform, opacity; /* Hardware acceleration */
            animation: fall linear infinite;
        }

        @keyframes fall {
            0% { transform: translate3d(0, -100px, 0) rotate(0deg); opacity: 0; }
            10% { opacity: 0.7; }
            70% { opacity: 0.7; }
            100% { transform: translate3d(0, 110vh, 0) rotate(360deg); opacity: 0; }
        }


        /* Navbar - Smooth */
        .navbar {
            background: rgba(47, 54, 64, 0.98);
            color: var(--text-light);
            display: flex;
            transform: translateZ(0); /* Hardware acceleration */
            justify-content: space-between;
            align-items: center;
            padding: 15px 60px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar .logo {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 600;
            display: flex;
            align-items: center;
            text-decoration: none;
            color: white;
            letter-spacing: 1px;
        }

        .navbar .logo span {
            color: var(--primary);
            margin-right: 12px;
            font-size: 36px;
            filter: drop-shadow(0 2px 4px rgba(69, 182, 73, 0.5));
        }

        .nav-links {
            display: flex;
            gap: 35px;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .nav-links li a {
            color: #d1d8e0;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            position: relative;
        }

        .nav-links li a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 50%;
            background-color: var(--primary);
            transition: all 0.3s ease;
        }

        .nav-links li a:hover, .nav-links li.active a {
            color: var(--primary);
            transform: translateY(-2px);
        }

        .nav-links li a:hover::after, .nav-links li.active a::after {
            width: 100%;
            left: 0;
        }

        .search-container {
            display: flex;
            align-items: center;
            background: rgba(255,255,255,0.1);
            border-radius: 30px;
            padding: 5px 15px;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .search-icon {
            font-size: 18px;
            cursor: pointer;
            color: var(--primary);
        }
        
        /* Main Container */
        .container {
            max-width: 1300px;
            margin: 50px auto;
            padding: 0 20px;
            position: relative;
            z-index: 10;
        }

        /* Gradient Button */
        .btn-premium {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 40px;
            font-weight: 700;
            letter-spacing: 1px;
            box-shadow: 0 8px 20px rgba(69, 182, 73, 0.4);
            display: inline-block;
            transition: all 0.4s ease;
            text-transform: uppercase;
            font-size: 14px;
        }

        .btn-premium:hover {
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 12px 25px rgba(69, 182, 73, 0.6);
        }

        .alert-success {
            color: #276749;
            background-color: #f0fff4;
            border-left: 4px solid #48bb78;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            font-weight: 600;
        }
    </style>
</head>
<body>

    <!-- Falling Container -->
    <div class="falling-elements" id="falling-elements"></div>

    <nav class="navbar">
        <a href="{{ route('foods.index') }}" class="logo">
            <span>🌿</span> PHƯỚC <span style="color:white; margin:0 0 0 5px;">FOOD</span>
        </a>
        <ul class="nav-links">
            <li class="{{ request()->routeIs('foods.*') ? 'active' : '' }}"><a href="{{ route('foods.index') }}">TRANG CHỦ</a></li>
            <li class="{{ request()->routeIs('pages.about') ? 'active' : '' }}"><a href="{{ route('pages.about') }}">GIỚI THIỆU</a></li>
            <li class="{{ request()->routeIs('pages.promotions') ? 'active' : '' }}"><a href="{{ route('pages.promotions') }}">SẢN PHẨM KHUYẾN MÃI</a></li>
            <li class="{{ request()->routeIs('pages.guide') ? 'active' : '' }}"><a href="{{ route('pages.guide') }}">HƯỚNG DẪN MUA HÀNG</a></li>
        </ul>
        <div class="search-container">
            <span style="color: #bbb; font-weight:600; margin-right:10px; font-size:13px;">TÌM KIẾM</span>
            <div class="search-icon">🔍</div>
        </div>
    </nav>

    <div class="container">
        @if (session('success'))
            <div class="alert-alert-success">
                ✅ {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>

    <!-- Optimized Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const container = document.getElementById('falling-elements');
            if(!container) return;
            const numLeaves = 15; // Kept at 15 for good visual without crowding

            // Use DocumentFragment to paint elements all at once
            const fragment = document.createDocumentFragment();

            for (let i = 0; i < numLeaves; i++) {
                const leaf = document.createElement('div');
                leaf.classList.add('leaf');
                
                const leftPos = Math.random() * 100;
                const animDuration = 5 + Math.random() * 10;
                const delay = Math.random() * 8;
                const size = 15 + Math.random() * 20;

                leaf.style.left = leftPos + 'vw';
                leaf.style.width = size + 'px';
                leaf.style.height = size + 'px';
                leaf.style.animationDuration = animDuration + 's';
                leaf.style.animationDelay = delay + 's';

                fragment.appendChild(leaf);
            }
            
            container.appendChild(fragment);
        });
    </script>
</body>
</html>

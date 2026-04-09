<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Locker.ID | Next-Gen Titip & Pinjam</title>
    <!-- Google Fonts: Plus Jakarta Sans + Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #050b1a;
            color: #eef5ff;
            overflow-x: hidden;
            position: relative;
        }

        /* Canvas Background for Particles */
        #particles-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
            opacity: 0.6;
        }

        /* Dynamic gradient overlay */
        .dynamic-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 20% 30%, rgba(37, 99, 235, 0.2), rgba(5, 11, 26, 0.95));
            z-index: 0;
            pointer-events: none;
        }

        .container {
            max-width: 1300px;
            margin: 0 auto;
            padding: 0 32px;
            position: relative;
            z-index: 2;
        }

        /* GLASS NAVBAR with NEON BORDER */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 0;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 20px;
            position: sticky;
            top: 20px;
            z-index: 100;
            backdrop-filter: blur(16px);
            background: rgba(10, 20, 40, 0.55);
            border-radius: 80px;
            padding: 12px 28px;
            border: 1px solid rgba(59, 130, 246, 0.3);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2), 0 0 0 0.5px rgba(255, 255, 255, 0.05);
            transition: all 0.3s;
        }

        .logo {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            background: linear-gradient(135deg, #FFFFFF, #A5F3FF, #FBBF24);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-shadow: 0 0 8px rgba(0, 255, 255, 0.3);
        }
        .logo i {
            font-size: 32px;
            background: none;
            -webkit-background-clip: unset;
            background-clip: unset;
            color: #f59e0b;
            filter: drop-shadow(0 0 6px #f59e0b);
        }
        .logo span {
            background: linear-gradient(135deg, #FDE047, #F97316);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .nav-links a {
            color: #cbd5f0;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            padding: 8px 20px;
            border-radius: 40px;
            transition: all 0.25s;
            letter-spacing: 0.3px;
            backdrop-filter: blur(4px);
        }
        .nav-links a i {
            margin-right: 6px;
            font-size: 13px;
        }
        .nav-links a:not(.btn-login):hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            box-shadow: 0 0 8px rgba(59,130,246,0.6);
            transform: translateY(-2px);
        }
        .btn-login {
            background: linear-gradient(95deg, #f97316, #f59e0b);
            color: #0a0f1f !important;
            font-weight: 800 !important;
            padding: 8px 26px !important;
            border-radius: 40px !important;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.5);
            border: none;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 20px rgba(245, 158, 11, 0.6);
            background: linear-gradient(95deg, #fbbf24, #f97316);
        }

        /* HERO SECTION - 3D text + animated glow */
        .hero {
            text-align: center;
            padding: 100px 0 80px;
            position: relative;
        }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(16, 185, 129, 0.15);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(16, 185, 129, 0.5);
            padding: 8px 24px;
            border-radius: 80px;
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 30px;
            letter-spacing: 1px;
            color: #6ee7b7;
        }
        .hero h1 {
            font-size: 68px;
            font-weight: 800;
            line-height: 1.12;
            letter-spacing: -2px;
            background: linear-gradient(145deg, #ffffff 20%, #b9e6ff 50%, #facc15 80%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 28px;
            text-shadow: 0 2px 20px rgba(0,0,0,0.3);
            animation: fadeSlideUp 0.9s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        }
        .hero h1 .highlight {
            background: linear-gradient(145deg, #ffb347, #ff6b08);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            display: inline-block;
            position: relative;
        }
        .hero p {
            font-size: 18px;
            color: #b9d0f0;
            max-width: 600px;
            margin: 0 auto 48px;
            line-height: 1.7;
            backdrop-filter: blur(4px);
            animation: fadeSlideUp 0.9s 0.1s backwards;
        }
        .hero-actions {
            display: flex;
            justify-content: center;
            gap: 24px;
            flex-wrap: wrap;
            animation: fadeSlideUp 0.9s 0.2s backwards;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 16px 38px;
            border-radius: 60px;
            text-decoration: none;
            font-weight: 700;
            font-size: 16px;
            transition: all 0.35s cubic-bezier(0.2, 0.9, 0.4, 1.2);
            border: none;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }
        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            transform: skewX(-25deg);
            transition: left 0.5s;
            z-index: -1;
        }
        .btn:hover::before {
            left: 100%;
        }
        .btn-primary {
            background: linear-gradient(105deg, #10b981, #047857);
            box-shadow: 0 8px 28px rgba(16, 185, 129, 0.5);
            color: white;
        }
        .btn-primary:hover {
            transform: scale(1.05) translateY(-5px);
            box-shadow: 0 20px 35px rgba(16, 185, 129, 0.7);
        }
        .btn-secondary {
            background: linear-gradient(105deg, #2563eb, #1e3a8a);
            box-shadow: 0 8px 28px rgba(37, 99, 235, 0.4);
            color: white;
        }
        .btn-secondary:hover {
            transform: scale(1.05) translateY(-5px);
            box-shadow: 0 20px 35px rgba(37, 99, 235, 0.6);
        }

        /* FEATURE CARDS 3D HOVER + NEON BORDER ANIMATION */
        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
            padding: 80px 0 70px;
        }
        .feature {
            background: rgba(12, 25, 45, 0.6);
            backdrop-filter: blur(12px);
            border-radius: 40px;
            padding: 40px 28px;
            text-align: center;
            transition: all 0.4s;
            border: 1px solid rgba(59,130,246,0.2);
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 35px -12px rgba(0,0,0,0.4);
        }
        .feature::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 40px;
            padding: 2px;
            background: linear-gradient(125deg, rgba(59,130,246,0.5), rgba(245,158,11,0.5));
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            opacity: 0;
            transition: opacity 0.4s;
        }
        .feature:hover::after {
            opacity: 1;
        }
        .feature:hover {
            transform: translateY(-12px);
            border-color: transparent;
            background: rgba(20, 40, 70, 0.75);
            box-shadow: 0 30px 45px -15px rgba(0, 0, 0, 0.6);
        }
        .feature-icon {
            font-size: 56px;
            margin-bottom: 24px;
            display: inline-block;
            background: linear-gradient(145deg, #facc15, #f97316);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            transition: transform 0.3s;
        }
        .feature:hover .feature-icon {
            transform: scale(1.1) rotate(2deg);
        }
        .feature h3 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 16px;
            letter-spacing: -0.3px;
        }
        .feature p {
            font-size: 15px;
            color: #bdd3ff;
            line-height: 1.6;
        }

        /* MODERN FOOTER */
        .footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            padding: 30px 0 40px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 30px;
            gap: 20px;
            font-size: 14px;
            color: #8ba3cf;
        }
        .footer .social {
            display: flex;
            gap: 20px;
        }
        .footer .social a {
            color: #8ba3cf;
            font-size: 20px;
            transition: all 0.2s;
        }
        .footer .social a:hover {
            color: #facc15;
            transform: translateY(-3px);
        }

        /* KEYFRAMES */
        @keyframes fadeSlideUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .hero h1 { font-size: 48px; }
            .features { gap: 20px; }
        }
        @media (max-width: 768px) {
            .container { padding: 0 24px; }
            .navbar { flex-direction: column; border-radius: 50px; padding: 16px 24px; top: 12px; }
            .nav-links { justify-content: center; width: 100%; }
            .hero { padding: 60px 0 50px; }
            .hero h1 { font-size: 38px; }
            .features { grid-template-columns: 1fr; max-width: 500px; margin: 0 auto; }
            .footer { flex-direction: column; text-align: center; }
        }
        @media (max-width: 480px) {
            .hero h1 { font-size: 30px; }
            .btn { padding: 12px 24px; width: 100%; justify-content: center; }
            .hero-actions { width: 100%; }
        }

        /* animated glow cursor follower (optional light) */
        .glow-cursor {
            position: fixed;
            width: 280px;
            height: 280px;
            background: radial-gradient(circle, rgba(37,99,235,0.2), transparent 70%);
            border-radius: 50%;
            pointer-events: none;
            z-index: 9999;
            transform: translate(-50%, -50%);
            transition: transform 0.05s;
        }
    </style>
</head>
<body>

    <canvas id="particles-canvas"></canvas>
    <div class="dynamic-bg"></div>
    <div class="glow-cursor" id="glowCursor"></div>

    <div class="container">
        <!-- NAVBAR GLASS -->
        <nav class="navbar">
            <a href="<?= base_url('/') ?>" class="logo">
                <i class="fas fa-cube"></i> Locker<span>.ID</span>
            </a>
            <div class="nav-links">
                <a href="<?= base_url('/') ?>"><i class="fas fa-home"></i> Home</a>
                <a href="<?= base_url('katalog') ?>"><i class="fas fa-box-open"></i> Pinjam Barang</a>
                <a href="<?= base_url('titip') ?>"><i class="fas fa-hand-holding-heart"></i> Titip Barang</a>
                <a href="<?= base_url('login') ?>" class="btn-login"><i class="fas fa-key"></i> Login Admin</a>
            </div>
        </nav>

        <!-- HERO SECTION -->
        <section class="hero">
            <div class="hero-badge">
                <i class="fas fa-shield-haltered"></i> SMART LOCKER SYSTEM 2.0
                <i class="fas fa-bolt"></i>
            </div>
            <h1>Titip & Pinjam Barang<br>dengan <span class="highlight">Experience Keren</span></h1>
            <p>Sistem pencatatan revolusioner untuk kebutuhan siswa. Proses super cepat, transparan real-time, dan selalu tercatat dengan teknologi mutakhir.</p>
            <div class="hero-actions">
                <a href="<?= base_url('katalog') ?>" class="btn btn-primary">
                    <i class="fas fa-search"></i> Pinjam Barang
                </a>
                <a href="<?= base_url('titip') ?>" class="btn btn-secondary">
                    <i class="fas fa-upload"></i> Titip Barang
                </a>
            </div>
        </section>

        <!-- FEATURES PREMIUM -->
        <section class="features">
            <div class="feature">
                <div class="feature-icon">
                    <i class="fas fa-shield-virus"></i> 🔒
                </div>
                <h3>Aman Terjamin</h3>
                <p>Enkripsi data & sistem pelacakan digital. Setiap transaksi tercatat immutable dan aman dari risiko kehilangan.</p>
            </div>
            <div class="feature">
                <div class="feature-icon">
                    <i class="fas fa-tachometer-alt"></i> ⚡
                </div>
                <h3>Cepat & Mudah</h3>
                <p>Pinjam dalam hitungan detik. Antarmuka intuitif, approval instan, dan notifikasi langsung ke pengguna.</p>
            </div>
            <div class="feature">
                <div class="feature-icon">
                    <i class="fas fa-award"></i> 🤝
                </div>
                <h3>Terpercaya</h3>
                <p>Ribuan siswa percaya. Rating 4.9/5 dari pengguna aktif. Sistem sudah teruji selama 3 tahun berturut-turut.</p>
            </div>
        </section>

        <!-- FOOTER MODERN -->
        <footer class="footer">
            <p><i class="far fa-copyright"></i> 2026 Locker.ID — All Rights Reserved | <i class="fas fa-microchip"></i> Next-Gen Locker</p>
            <div class="social">
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-discord"></i></a>
                <a href="#"><i class="fab fa-github-alt"></i></a>
            </div>
        </footer>
    </div>

    <!-- JS: Particles + Cursor Effect + Scroll Animation -->
    <script>
        // ---------------------- PARTICLES BACKGROUND (Canvas) ----------------------
        const canvas = document.getElementById('particles-canvas');
        const ctx = canvas.getContext('2d');
        let width = window.innerWidth;
        let height = window.innerHeight;
        let particles = [];

        function resizeCanvas() {
            width = window.innerWidth;
            height = window.innerHeight;
            canvas.width = width;
            canvas.height = height;
        }

        class Particle {
            constructor() {
                this.x = Math.random() * width;
                this.y = Math.random() * height;
                this.size = Math.random() * 2.5 + 1;
                this.speedX = (Math.random() - 0.5) * 0.4;
                this.speedY = (Math.random() - 0.5) * 0.3;
                this.opacity = Math.random() * 0.5 + 0.2;
                this.color = `rgba(100, 150, 255, ${this.opacity})`;
            }
            update() {
                this.x += this.speedX;
                this.y += this.speedY;
                if (this.x < 0) this.x = width;
                if (this.x > width) this.x = 0;
                if (this.y < 0) this.y = height;
                if (this.y > height) this.y = 0;
            }
            draw() {
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                ctx.fillStyle = this.color;
                ctx.fill();
            }
        }

        function initParticles() {
            particles = [];
            const particleCount = Math.min(120, Math.floor(width * height / 8000));
            for (let i = 0; i < particleCount; i++) {
                particles.push(new Particle());
            }
        }

        function animateParticles() {
            ctx.clearRect(0, 0, width, height);
            for (let p of particles) {
                p.update();
                p.draw();
            }
            requestAnimationFrame(animateParticles);
        }

        window.addEventListener('resize', () => {
            resizeCanvas();
            initParticles();
        });

        resizeCanvas();
        initParticles();
        animateParticles();

        // ---------------------- GLOW CURSOR (subtle radial) ----------------------
        const cursorGlow = document.getElementById('glowCursor');
        document.addEventListener('mousemove', (e) => {
            if (cursorGlow) {
                cursorGlow.style.transform = `translate(${e.clientX}px, ${e.clientY}px) translate(-50%, -50%)`;
            }
        });

        // ---------------------- SCROLL REVEAL ANIMATION (Intersection Observer) ----------------------
        const fadeElements = document.querySelectorAll('.feature, .hero-badge, .hero h1, .hero p, .hero-actions');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.2, rootMargin: '0px 0px -50px 0px' });

        fadeElements.forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'opacity 0.7s ease, transform 0.7s ease';
            observer.observe(el);
        });
        // Force initial visible for hero already partly visible
        setTimeout(() => {
            document.querySelectorAll('.hero h1, .hero p, .hero-actions, .hero-badge').forEach(el => {
                const rect = el.getBoundingClientRect();
                if (rect.top < window.innerHeight - 100) {
                    el.style.opacity = '1';
                    el.style.transform = 'translateY(0)';
                }
            });
        }, 200);

        // additional small floating effect for cards
        const cards = document.querySelectorAll('.feature');
        cards.forEach(card => {
            card.addEventListener('mouseenter', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                card.style.setProperty('--x', `${x}px`);
                card.style.setProperty('--y', `${y}px`);
            });
        });
    </script>
    <style>
        /* additional micro animations for hero text and buttons */
        .hero h1 {
            animation: fadeSlideUp 0.9s forwards !important;
            opacity: 1 !important;
            transform: translateY(0) !important;
        }
        .hero p, .hero-actions, .hero-badge {
            opacity: 1 !important;
            transform: translateY(0) !important;
        }
        /* smooth hover on buttons */
        .btn {
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        /* Glass navbar shadow improvement */
        .navbar {
            backdrop-filter: blur(18px);
            background: rgba(8, 18, 32, 0.65);
        }
        /* custom scroll */
        ::-webkit-scrollbar {
            width: 5px;
        }
        ::-webkit-scrollbar-track {
            background: #0a0f1a;
        }
        ::-webkit-scrollbar-thumb {
            background: #f59e0b;
            border-radius: 12px;
        }
        .feature-icon i, .feature-icon {
            font-style: normal;
        }
    </style>
</body>
</html>
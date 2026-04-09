<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Admin Access | Locker.ID</title>
    <!-- Google Fonts + Icons -->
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
            min-height: 100vh;
            background: radial-gradient(circle at 10% 20%, #0a0f2a, #020617);
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow-x: hidden;
        }

        /* animated gradient orbs */
        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(90px);
            opacity: 0.5;
            pointer-events: none;
            z-index: 0;
            animation: floatOrb 18s infinite alternate ease-in-out;
        }
        .orb1 {
            width: 50vw;
            height: 50vw;
            background: radial-gradient(circle, #3b82f6, #1e3a8a);
            top: -20vh;
            left: -15vw;
        }
        .orb2 {
            width: 45vw;
            height: 45vw;
            background: radial-gradient(circle, #f59e0b, #b45309);
            bottom: -30vh;
            right: -20vw;
            animation-duration: 24s;
        }
        .orb3 {
            width: 35vw;
            height: 35vw;
            background: radial-gradient(circle, #10b981, #047857);
            top: 50vh;
            right: 10vw;
            animation-duration: 20s;
            opacity: 0.3;
        }
        @keyframes floatOrb {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(8%, 10%) scale(1.2); }
        }

        /* main container glassmorphism */
        .login-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 460px;
            margin: 20px;
            animation: fadeSlideUp 0.8s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        }

        .glass-card {
            background: rgba(15, 25, 45, 0.55);
            backdrop-filter: blur(16px);
            border-radius: 48px;
            padding: 40px 36px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 25px 45px rgba(0, 0, 0, 0.3), 0 0 0 0.5px rgba(255, 255, 255, 0.05);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 35px 55px rgba(0, 0, 0, 0.4);
            border-color: rgba(245, 158, 11, 0.4);
        }

        /* header */
        .login-header {
            text-align: center;
            margin-bottom: 36px;
        }
        .logo-icon {
            font-size: 58px;
            background: linear-gradient(145deg, #facc15, #f97316);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 12px;
            display: inline-block;
        }
        .login-header h2 {
            font-size: 32px;
            font-weight: 800;
            background: linear-gradient(135deg, #ffffff, #cbd5f0);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: -0.5px;
        }
        .login-header p {
            color: #9cb2e6;
            font-size: 14px;
            margin-top: 8px;
        }

        /* error message */
        .error-message {
            background: rgba(231, 76, 60, 0.2);
            backdrop-filter: blur(8px);
            border-left: 4px solid #e74c3c;
            padding: 14px 18px;
            border-radius: 20px;
            margin-bottom: 28px;
            color: #fecaca;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .error-message i {
            font-size: 20px;
            color: #f87171;
        }

        /* input fields modern */
        .input-group {
            margin-bottom: 24px;
            position: relative;
        }
        .input-group i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #9cb2e6;
            font-size: 18px;
            transition: color 0.2s;
            pointer-events: none;
        }
        .input-group input {
            width: 100%;
            padding: 16px 16px 16px 48px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 40px;
            font-size: 15px;
            font-weight: 500;
            color: #f0f4fc;
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: all 0.25s;
            outline: none;
        }
        .input-group input:focus {
            border-color: #f59e0b;
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.2);
        }
        .input-group input::placeholder {
            color: #8ba3cf;
            font-weight: 400;
        }

        /* button super keren */
        .login-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(105deg, #f59e0b, #ea580c);
            border: none;
            border-radius: 60px;
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-top: 12px;
            box-shadow: 0 10px 20px -5px rgba(245, 158, 11, 0.4);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .login-btn i {
            transition: transform 0.2s;
        }
        .login-btn:hover {
            transform: scale(1.02) translateY(-3px);
            background: linear-gradient(105deg, #fbbf24, #f97316);
            box-shadow: 0 20px 30px -8px rgba(245, 158, 11, 0.6);
        }
        .login-btn:hover i {
            transform: translateX(5px);
        }

        /* back link stylish */
        .back-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 28px;
            color: #b9ceff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.2s;
            width: fit-content;
            margin-left: auto;
            margin-right: auto;
        }
        .back-link i {
            transition: transform 0.2s;
        }
        .back-link:hover {
            color: #facc15;
        }
        .back-link:hover i {
            transform: translateX(-4px);
        }

        /* footer tiny */
        .login-footer {
            text-align: center;
            margin-top: 28px;
            font-size: 11px;
            color: #5f7eb0;
        }

        /* animation */
        @keyframes fadeSlideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* responsive */
        @media (max-width: 500px) {
            .glass-card {
                padding: 32px 24px;
            }
            .login-header h2 {
                font-size: 28px;
            }
            .logo-icon {
                font-size: 48px;
            }
        }
    </style>
</head>
<body>

    <!-- animated orbs -->
    <div class="orb orb1"></div>
    <div class="orb orb2"></div>
    <div class="orb orb3"></div>

    <div class="login-container">
        <div class="glass-card">
            <div class="login-header">
                <div class="logo-icon">
                    <i class="fas fa-cube"></i>
                </div>
                <h2>Admin Access</h2>
                <p>Masuk ke dashboard kontrol Locker.ID</p>
            </div>

            <?php if(isset($_GET['error'])): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-triangle"></i>
                <span>Username atau password salah! Silakan coba lagi.</span>
            </div>
            <?php endif; ?>

            <form action="<?= base_url('login/proses') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" name="username" placeholder="Username" autocomplete="off" required>
                </div>
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <button type="submit" class="login-btn">
                    <span>MASUK DASHBOARD</span> <i class="fas fa-arrow-right"></i>
                </button>
            </form>

            <a href="<?= base_url('/') ?>" class="back-link">
                <i class="fas fa-chevron-left"></i> Kembali ke Beranda
            </a>
            <div class="login-footer">
                <i class="fas fa-shield-alt"></i> Sistem aman & terenkripsi
            </div>
        </div>
    </div>

    <!-- tiny script untuk floating effect (opsional) -->
    <script>
        // menambahkan efek particle sederhana di background? (opsional, tidak mengganggu)
        // hanya untuk mempercantik
        if (typeof window !== 'undefined') {
            // optional: tambahkan interaksi hover pada card
            const card = document.querySelector('.glass-card');
            if (card) {
                card.addEventListener('mousemove', (e) => {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    const centerX = rect.width / 2;
                    const centerY = rect.height / 2;
                    const rotateX = (y - centerY) / 20;
                    const rotateY = (centerX - x) / 20;
                    card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-5px)`;
                });
                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) translateY(0px)';
                });
            }
        }
    </script>
</body>
</html>
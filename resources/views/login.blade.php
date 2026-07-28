<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instructor Login | {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-deep: #0f172a;
            --bg-mid: #1d4ed8;
            --bg-soft: #22d3ee;
            --card-bg: rgba(255, 255, 255, 0.9);
            --card-border: rgba(255, 255, 255, 0.5);
            --text-main: #0f172a;
            --text-muted: #475569;
            --accent: #ea580c;
            --accent-dark: #c2410c;
            --error-bg: #fef2f2;
            --error-text: #991b1b;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Sora", sans-serif;
            color: var(--text-main);
            background:
                radial-gradient(900px 500px at -5% -15%, rgba(255, 255, 255, 0.25), transparent 60%),
                radial-gradient(720px 420px at 110% 110%, rgba(34, 211, 238, 0.4), transparent 55%),
                linear-gradient(130deg, var(--bg-deep) 0%, #1e293b 35%, var(--bg-mid) 75%, var(--bg-soft) 100%);
            display: grid;
            place-items: center;
            padding: 24px;
        }

        .shell {
            width: min(1020px, 100%);
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            background: rgba(15, 23, 42, 0.22);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 26px 80px rgba(2, 6, 23, 0.4);
            animation: fadeUp 0.7s ease;
        }

        .intro {
            position: relative;
            padding: clamp(28px, 4vw, 52px);
            color: #f8fafc;
            overflow: hidden;
        }

        .intro::after {
            content: "";
            position: absolute;
            width: 240px;
            aspect-ratio: 1;
            border-radius: 999px;
            right: -65px;
            bottom: -70px;
            background: rgba(255, 255, 255, 0.13);
            filter: blur(2px);
            animation: floatBlob 6s ease-in-out infinite;
        }

        .kicker {
            font-size: 12px;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            opacity: 0.8;
            font-weight: 700;
        }

        .title {
            margin: 14px 0 12px;
            font-size: clamp(30px, 4.4vw, 50px);
            line-height: 1.06;
            font-weight: 800;
            letter-spacing: -0.03em;
        }

        .lead {
            margin: 0;
            max-width: 38ch;
            color: rgba(248, 250, 252, 0.86);
            line-height: 1.72;
            font-size: 14px;
        }

        .auth-card {
            background: var(--card-bg);
            border-left: 1px solid var(--card-border);
            padding: clamp(24px, 3vw, 42px);
            display: grid;
            align-content: center;
            gap: 18px;
        }

        .auth-title {
            margin: 0;
            font-size: 27px;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .auth-subtitle {
            margin: 0;
            color: var(--text-muted);
            font-size: 14px;
            line-height: 1.6;
        }

        .error {
            background: var(--error-bg);
            color: var(--error-text);
            border: 1px solid #fecaca;
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 13px;
            line-height: 1.5;
        }

        .google-btn {
            width: 100%;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: white;
            border: 1px solid #d4d4d8;
            border-radius: 14px;
            padding: 13px 16px;
            font-size: 14px;
            color: #0f172a;
            font-weight: 600;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .google-btn:hover {
            transform: translateY(-1px);
            border-color: #a1a1aa;
            box-shadow: 0 14px 25px rgba(15, 23, 42, 0.16);
        }

        .google-btn:active {
            transform: translateY(0);
        }

        .google-icon {
            width: 18px;
            height: 18px;
            display: block;
        }

        .note {
            margin: 0;
            font-size: 12px;
            color: #64748b;
            line-height: 1.6;
        }

        .highlight {
            color: var(--accent);
            font-weight: 700;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(14px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes floatBlob {
            0%,
            100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-16px);
            }
        }

        @media (max-width: 880px) {
            .shell {
                grid-template-columns: 1fr;
                max-width: 560px;
            }

            .auth-card {
                border-left: none;
                border-top: 1px solid var(--card-border);
            }

            .lead {
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <main class="shell">
        <section class="intro">
            <p class="kicker">{{ config('app.name') }}</p>
            <h1 class="title">Coach Better.<br>Track Smarter.</h1>
            <p class="lead">
                Masuk ke dashboard instructor untuk mengelola kelas, memantau progress member, dan menjaga performa latihan tetap konsisten setiap hari.
            </p>
        </section>

        <section class="auth-card">
            <h2 class="auth-title">Instructor Login</h2>
            <p class="auth-subtitle">Gunakan akun Google yang sudah terdaftar sebagai instructor.</p>

            @if(session('error'))
                <div class="error">{{ session('error') }}</div>
            @endif

            <a href="{{ route('instructor.google.redirect') }}" class="google-btn">
                <svg class="google-icon" viewBox="0 0 48 48" aria-hidden="true">
                    <path fill="#FFC107" d="M43.611 20.083H42V20H24v8h11.303C33.655 32.657 29.193 36 24 36c-6.627 0-12-5.373-12-12S17.373 12 24 12c3.059 0 5.844 1.152 7.961 3.039l5.657-5.657C34.053 6.053 29.27 4 24 4 12.955 4 4 12.955 4 24s8.955 20 20 20 20-8.955 20-20c0-1.341-.138-2.65-.389-3.917z"/>
                    <path fill="#FF3D00" d="M6.306 14.691l6.571 4.819C14.655 15.108 18.961 12 24 12c3.059 0 5.844 1.152 7.961 3.039l5.657-5.657C34.053 6.053 29.27 4 24 4c-7.682 0-14.305 4.337-17.694 10.691z"/>
                    <path fill="#4CAF50" d="M24 44c5.167 0 9.86-1.977 13.409-5.197l-6.19-5.238C29.146 35.091 26.672 36 24 36c-5.172 0-9.621-3.318-11.283-7.946l-6.522 5.024C9.544 39.556 16.155 44 24 44z"/>
                    <path fill="#1976D2" d="M43.611 20.083H42V20H24v8h11.303a12.048 12.048 0 0 1-4.084 5.565h.003l6.19 5.238C36.971 39.205 44 34 44 24c0-1.341-.138-2.65-.389-3.917z"/>
                </svg>
                Sign in with Google
            </a>

            <p class="note">
                Akses dibatasi untuk instructor yang terdaftar. Jika belum bisa masuk, hubungi <span class="highlight">admin {{ config('app.name') }}</span>.
            </p>
        </section>
    </main>
</body>
</html>

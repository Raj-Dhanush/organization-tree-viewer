<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ELTRIVE Organization Reporting Portal login">
    <title><?= esc($pageTitle ?? 'ELTRIVE Login') ?></title>
    <link rel="shortcut icon" type="image/png" href="/favicon.ico">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" integrity="sha384-B5mH8lls3x93hFKfDEXK4OfV4oYqrQ4pR05l+Nf6I3fR9P8pGyGIzT0KT4b2lf4N" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            color-scheme: light;
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            --bg: #f4f7fb;
            --surface: #ffffff;
            --surface-soft: rgba(255, 255, 255, .9);
            --text: #0f172a;
            --text-muted: #5f687f;
            --border: rgba(15, 23, 42, .12);
            --primary: #0f9d58;
            --primary-strong: #0b7a40;
            --primary-soft: rgba(15, 157, 88, .14);
            --shadow: 0 28px 65px rgba(15, 23, 42, .12);
        }

        html[data-theme='dark'] {
            color-scheme: dark;
            --bg: #08131f;
            --surface: #0f1b2d;
            --surface-soft: rgba(15, 23, 42, .52);
            --text: #f8fafc;
            --text-muted: #94a3b8;
            --border: rgba(148, 163, 184, .16);
            --primary: #24b14a;
            --primary-strong: #1c8a3a;
            --primary-soft: rgba(36, 177, 74, .18);
            --shadow: 0 32px 75px rgba(0, 0, 0, .35);
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: radial-gradient(circle at top left, rgba(15, 157, 88, .11), transparent 24%),
                radial-gradient(circle at bottom right, rgba(15, 157, 88, .09), transparent 18%),
                linear-gradient(180deg, var(--bg) 0%, #eef5f4 42%, var(--bg) 100%);
            color: var(--text);
            font-family: inherit;
            font-size: 1rem;
            line-height: 1.6;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background: radial-gradient(circle at 20% 10%, rgba(15, 157, 88, .08), transparent 12%),
                radial-gradient(circle at 80% 20%, rgba(15, 157, 88, .06), transparent 11%);
            pointer-events: none;
        }

        .login-shell {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 2rem 1rem;
        }

        .login-frame {
            width: min(1080px, 100%);
            display: grid;
            grid-template-columns: 1.15fr 1fr;
            border-radius: 2rem;
            background: var(--surface);
            box-shadow: var(--shadow);
            overflow: hidden;
            border: 1px solid var(--border);
            animation: fadeInUp 0.9s ease both;
        }

        .login-panel {
            position: relative;
            padding: 3rem 3rem 3rem 4rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 1.5rem;
            background: linear-gradient(180deg, rgba(15, 157, 88, .14), rgba(15, 157, 88, 0) 58%);
        }

        .login-panel::after {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 10% 20%, rgba(255,255,255,.26), transparent 14%),
                radial-gradient(circle at 85% 10%, rgba(255,255,255,.18), transparent 12%);
            pointer-events: none;
        }

        .panel-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            position: relative;
            z-index: 1;
        }

        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: .65rem;
            padding: .75rem 1rem;
            border-radius: 999px;
            background: rgba(15, 157, 88, .18);
            color: var(--text);
            width: fit-content;
            font-weight: 700;
            letter-spacing: .03em;
        }

        .brand-badge i {
            color: var(--primary);
            font-size: 1.2rem;
        }

        .theme-switch {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            border: 1px solid var(--border);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--surface-soft);
            color: var(--text);
            transition: transform .25s ease, background .25s ease, border-color .25s ease;
        }

        .theme-switch:hover,
        .theme-switch:focus-visible {
            transform: scale(1.05);
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 0.2rem rgba(15, 157, 88, .16);
        }

        .login-panel h1 {
            font-size: clamp(2.2rem, 2.8vw, 3.4rem);
            margin-bottom: 0;
            line-height: 1.05;
            position: relative;
            z-index: 1;
        }

        .panel-copy {
            font-size: 1rem;
            color: var(--text-muted);
            max-width: 44rem;
            line-height: 1.75;
            position: relative;
            z-index: 1;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
            position: relative;
            z-index: 1;
        }

        .feature-card {
            display: flex;
            align-items: flex-start;
            gap: .9rem;
            padding: 1rem 1rem 1rem 1rem;
            border-radius: 1.4rem;
            background: var(--surface-soft);
            border: 1px solid var(--border);
            box-shadow: 0 16px 35px rgba(15, 23, 42, .06);
            transition: transform .25s ease, box-shadow .25s ease, background .25s ease;
        }

        html[data-theme='dark'] .feature-card {
            background: rgba(15, 27, 45, .65);
            border-color: rgba(148, 163, 184, .22);
        }

        .feature-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 40px rgba(15, 23, 42, .1);
        }

        .feature-card i {
            width: 2.3rem;
            height: 2.3rem;
            border-radius: 12px;
            display: grid;
            place-items: center;
            color: #fff;
            background: linear-gradient(135deg, var(--primary), var(--primary-strong));
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .feature-card span {
            display: block;
            font-weight: 600;
            color: var(--text);
            line-height: 1.4;
        }

        .hierarchy-graph {
            position: relative;
            min-height: 170px;
            border-radius: 1.75rem;
            overflow: hidden;
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255,255,255,.2);
            display: grid;
            place-items: center;
            padding: 1.5rem;
            color: var(--text-muted);
            font-size: 0.95rem;
            backdrop-filter: blur(10px);
        }

        .hierarchy-graph::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(circle at 20% 20%, rgba(15,157,88,.18) 0, transparent 18%),
                radial-gradient(circle at 85% 30%, rgba(15,157,88,.12) 0, transparent 15%);
            pointer-events: none;
        }

        .hierarchy-graph svg {
            width: 100%;
            height: auto;
            max-width: 320px;
            position: relative;
            z-index: 1;
        }

        .login-box {
            padding: 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: var(--surface);
            align-items: center;
        }

        .login-card {
            margin: 0 auto;
            max-width: 520px;
            width: 100%;
            border: none;
            border-radius: 1.75rem;
            box-shadow: var(--shadow);
            background: var(--surface);
        }

        .login-card .card-body {
            padding: 3rem;
        }

        .login-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .logo-block {
            display: inline-flex;
            align-items: center;
            gap: .85rem;
        }

        .logo-block img {
            width: 54px;
            height: auto;
            border-radius: 14px;
            object-fit: contain;
            box-shadow: 0 14px 35px rgba(15, 23, 42, .08);
        }

        .logo-block span {
            display: grid;
            gap: 0.15rem;
            line-height: 1.2;
        }

        .logo-block strong {
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: .03em;
            color: var(--text);
        }

        .login-card .card-title {
            margin-bottom: 0.25rem;
            font-size: 1.8rem;
            font-weight: 800;
        }

        .login-card .card-title + .text-muted {
            margin-bottom: 1.4rem;
        }

        .login-card form label {
            display: block;
            margin-bottom: 0.75rem;
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--text);
        }

        .input-with-icon {
            position: relative;
            width: 100%;
        }

        .input-with-icon .input-icon {
            position: absolute;
            top: 50%;
            left: 1rem;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 1.05rem;
            z-index: 2;
            pointer-events: none;
        }

        .input-with-icon .form-control {
            width : 100%;
            min-height: 3.5rem;
            padding-left: 3.4rem;
            padding-right: 3.5rem;
            border-radius: 0.9rem;
            background: var(--surface-soft);
            border: 1px solid var(--border);
            font-size: 1rem;
            transition: border-color .25s ease, box-shadow .25s ease, background .25s ease;
        }

        .input-with-icon .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.22rem rgba(15, 157, 88, .17);
            background: var(--surface);
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 1.2rem;
            transform: translateY(-50%);
            width: 2rem;
            height: 2rem;
            border: none;
            background:transparent;
            color: var(--text-muted);
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            border-radius: 50%;
            transition: transform .25s ease, color .25s ease, background .25s ease;
            z-index: 3;
        }

        .password-toggle:hover,
        .password-toggle:focus-visible {
            color: var(--primary);
            background: rgba(15, 157, 88, .1);
            outline: none;
            transform: translateY(-50%) scale(1.05);
        }

        .invalid-feedback {
            display: none;
            margin-top: 0.5rem;
            margin-left: 0.25rem;
            font-size: 0.86rem;
            color: var(--text-muted);
        }

        .invalid-feedback {
            display: block;
            color: #dc3545;
            font-size: .875rem;
            margin-top: .35rem;
        }
        .invalid-feedback:empty {
            display: none;
        }

        .btn-eltrive {
            background-color: var(--primary);
            border: none;
            border-radius: 1rem;
            padding: 1rem 1.4rem;
            min-height: 54px;
            min-width: 220px;
            max-width: 320px;
            width: 100%;
            margin: 0 auto;
            display: flex;
            justify-content: center !important;
            align-items: center;
            text-align: center;
            font-size: 1rem;
            font-weight: 700;
            transition: transform .22s ease, background-color .22s ease, box-shadow .22s ease;
            box-shadow: 0 18px 30px rgba(15, 157, 88, .16);
        }

        .login-card form > .mb-4 {
            margin-bottom: 2.1rem;
        }

        .mb-4 + .mb-4 {
            margin-top: 0;
        }

        .btn-eltrive:hover,
        .btn-eltrive:focus {
            background-color: var(--primary-strong);
            transform: translateY(-1px) scale(1.01);
            box-shadow: 0 22px 35px rgba(15, 157, 88, .18);
            color: #fff;
        }

        .btn-eltrive:active {
            transform: translateY(0) scale(0.995);
        }

        .login-footer {
            margin-top: 1.75rem;
            color: var(--text-muted);
            text-align: center;
            font-size: 0.92rem;
        }

        .login-box .form-check-input:focus-visible,
        .form-control:focus-visible,
        .theme-switch:focus-visible,
        .password-toggle:focus-visible {
            outline: 3px solid rgba(15, 157, 88, .18);
            outline-offset: 2px;
        }

        .fade-in-up {
            opacity: 0;
            transform: translateY(22px);
            animation: fadeInUp 0.9s ease forwards;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 980px) {
            .login-frame {
                grid-template-columns: 1fr;
            }

            .login-panel {
                padding: 2rem 2rem 2rem 2rem;
            }

            .panel-top {
                flex-direction: column;
                align-items: flex-start;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .login-panel,
            .login-box {
                padding: 1.5rem 1.25rem;
            }

            .login-card .card-body {
                padding: 1.75rem;
            }

            .login-frame {
                border-radius: 1.4rem;
            }

            .input-with-icon .form-control {
                height: 3.6rem;
                min-height: 3.6rem;
                border-radius: 0.75rem;
            }

            .login-head {
                flex-direction: column;
                align-items: flex-start;
            }

            .hero-visual {
                display: none;
            }
        }
    </style>
</head>
<body>
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Sign In · C1V1X</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700|sora:400,500,600,700" rel="stylesheet" />

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        /* ============================================================
           C1V1X — AUTH (editorial dark, amber accent)
           ============================================================ */
        :root {
            --ink: #0a0a0b;
            --ink-2: #0f0f11;
            --ink-3: #141416;
            --line: rgba(255,255,255,0.08);
            --line-2: rgba(255,255,255,0.14);
            --paper: #f4f1ea;
            --muted: #8a8a8f;
            --muted-2: #5c5c62;
            --amber: #e5a00d;
            --amber-2: #c9880a;
            --danger: #fb7185;
            --success: #34d399;
            --r: 4px;
            --display: 'Sora', system-ui, sans-serif;
            --ui: 'Instrument Sans', system-ui, sans-serif;
        }

        * { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; height: 100%; }

        body.auth-body {
            font-family: var(--ui);
            background: var(--ink);
            color: var(--paper);
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
            overflow-x: hidden;
        }

        /* ============================================================
           LEFT — editorial panel
           ============================================================ */
        .panel-left {
            position: relative;
            padding: 56px 64px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border-right: 1px solid var(--line);
            overflow: hidden;
            background: var(--ink-2);
        }

        /* Blueprint grid — hand-set, not a full-page pattern */
        .blueprint {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(var(--line) 1px, transparent 1px),
                linear-gradient(90deg, var(--line) 1px, transparent 1px);
            background-size: 72px 72px;
            background-position: -1px -1px;
            mask-image: linear-gradient(180deg, rgba(0,0,0,0.9), rgba(0,0,0,0.25) 60%, transparent);
            -webkit-mask-image: linear-gradient(180deg, rgba(0,0,0,0.9), rgba(0,0,0,0.25) 60%, transparent);
            pointer-events: none;
        }

        /* One drawn corner mark — a deliberate detail */
        .corner-mark {
            position: absolute;
            top: 40px;
            right: 40px;
            width: 28px;
            height: 28px;
            border-top: 1px solid var(--amber);
            border-right: 1px solid var(--amber);
            opacity: .65;
        }
        .corner-mark::after {
            content: "";
            position: absolute;
            top: 6px;
            right: 6px;
            width: 6px;
            height: 6px;
            background: var(--amber);
        }

        .brand {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: baseline;
            gap: 10px;
        }
        .brand h1 {
            margin: 0;
            font-family: var(--display);
            font-weight: 600;
            font-size: 22px;
            letter-spacing: 0.14em;
            color: var(--paper);
        }
        .brand span {
            font-size: 11px;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--muted);
        }

        .headline {
            position: relative;
            z-index: 1;
            max-width: 520px;
            margin: 0;
        }
        .headline .kicker {
            font-size: 11px;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: var(--amber);
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .headline .kicker::before {
            content: "";
            width: 28px;
            height: 1px;
            background: var(--amber);
        }
        .headline h2 {
            font-family: var(--display);
            font-weight: 600;
            font-size: clamp(36px, 4.2vw, 58px);
            line-height: 1.06;
            letter-spacing: -0.025em;
            margin: 0 0 22px;
            color: var(--paper);
        }
        .headline h2 em {
            font-style: normal;
            color: var(--amber);
        }
        .headline p {
            font-size: 15px;
            line-height: 1.65;
            color: var(--muted);
            margin: 0;
            max-width: 420px;
        }

        .footnote {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11.5px;
            letter-spacing: 0.04em;
            color: var(--muted-2);
            border-top: 1px solid var(--line);
            padding-top: 22px;
        }
        .footnote .status {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .footnote .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--success);
            box-shadow: 0 0 0 3px rgba(52,211,153,0.14);
        }

        /* ============================================================
           RIGHT — form
           ============================================================ */
        .panel-right {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 56px 64px;
            background: var(--ink);
        }

        .form-wrap {
            width: 100%;
            max-width: 380px;
        }

        .form-head {
            margin-bottom: 34px;
        }
        .form-head .eyebrow {
            font-size: 11px;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: var(--muted-2);
            margin-bottom: 12px;
        }
        .form-head h3 {
            font-family: var(--display);
            font-weight: 600;
            font-size: 28px;
            line-height: 1.15;
            letter-spacing: -0.02em;
            margin: 0 0 8px;
            color: var(--paper);
        }
        .form-head p {
            margin: 0;
            font-size: 14px;
            color: var(--muted);
        }

        /* Alerts */
        .alert {
            display: flex;
            gap: 9px;
            align-items: flex-start;
            padding: 10px 12px;
            font-size: 13px;
            line-height: 1.45;
            margin-bottom: 18px;
            border-left: 2px solid;
            background: rgba(255,255,255,0.02);
        }
        .alert i { font-size: 15px; margin-top: 1px; flex-shrink: 0; }
        .alert div { display: grid; gap: 3px; }
        .alert-danger { border-color: var(--danger); color: #ffd7de; }
        .alert-danger i { color: var(--danger); }
        .alert-success { border-color: var(--success); color: #c7f9e4; }
        .alert-success i { color: var(--success); }

        /* Form */
        .form { display: grid; gap: 22px; }

        .field { display: grid; gap: 8px; }
        .field-row {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
        }
        .field label {
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--muted);
        }
        .field-link {
            font-size: 12px;
            color: var(--muted-2);
            text-decoration: none;
            border-bottom: 1px solid transparent;
            transition: color .2s ease, border-color .2s ease;
        }
        .field-link:hover {
            color: var(--amber);
            border-bottom-color: var(--amber);
        }

        /* Underline-style input — no boxes, feels crafted */
        .input {
            position: relative;
            display: flex;
            align-items: center;
            border-bottom: 1px solid var(--line-2);
            transition: border-color .25s ease;
        }
        .input:focus-within { border-bottom-color: var(--amber); }

        .input i {
            font-size: 15px;
            color: var(--muted-2);
            margin-right: 10px;
            transition: color .25s ease;
        }
        .input:focus-within i { color: var(--amber); }

        .input input {
            flex: 1;
            height: 44px;
            background: transparent;
            border: none;
            outline: none;
            color: var(--paper);
            font-family: var(--ui);
            font-size: 15px;
            padding: 0;
        }
        .input input::placeholder { color: var(--muted-2); }
        .input input:-webkit-autofill,
        .input input:-webkit-autofill:hover,
        .input input:-webkit-autofill:focus {
            -webkit-text-fill-color: var(--paper);
            -webkit-box-shadow: 0 0 0 1000px var(--ink) inset;
            transition: background-color 9999s ease-in-out 0s;
        }

        .eye {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            background: transparent;
            border: none;
            color: var(--muted-2);
            cursor: pointer;
            font-size: 15px;
            border-radius: var(--r);
            transition: color .2s ease, background .2s ease;
        }
        .eye:hover { color: var(--paper); background: rgba(255,255,255,0.04); }

        /* Checkbox — square, editorial */
        .remember {
            display: inline-flex;
            align-items: center;
            font-size: 13px;
            color: var(--muted);
            cursor: pointer;
            user-select: none;
        }
        .remember input { position: absolute; opacity: 0; width: 0; height: 0; }
        .remember span { position: relative; padding-left: 26px; }
        .remember span::before {
            content: "";
            position: absolute;
            left: 0; top: 50%; transform: translateY(-50%);
            width: 15px; height: 15px;
            border: 1px solid var(--line-2);
            background: transparent;
            transition: all .18s ease;
        }
        .remember input:checked + span::before {
            background: var(--amber);
            border-color: var(--amber);
        }
        .remember span::after {
            content: "";
            position: absolute;
            left: 5px; top: 50%;
            width: 5px; height: 9px;
            border: solid var(--ink);
            border-width: 0 2px 2px 0;
            transform: translateY(-65%) rotate(45deg) scale(0);
            transition: transform .18s ease;
        }
        .remember input:checked + span::after { transform: translateY(-65%) rotate(45deg) scale(1); }

        /* Submit — flat, quiet, confident */
        .submit {
            display: inline-flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            height: 52px;
            margin-top: 6px;
            padding: 0 20px;
            background: var(--paper);
            color: var(--ink);
            border: none;
            border-radius: var(--r);
            font-family: var(--ui);
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 0.02em;
            cursor: pointer;
            transition: background .2s ease, color .2s ease, transform .15s ease;
        }
        .submit:hover {
            background: var(--amber);
            color: var(--ink);
        }
        .submit:active { transform: translateY(1px); }
        .submit i { font-size: 16px; transition: transform .2s ease; }
        .submit:hover i { transform: translateX(4px); }

        .form-foot {
            margin-top: 26px;
            padding-top: 20px;
            border-top: 1px solid var(--line);
            font-size: 12.5px;
            color: var(--muted-2);
            line-height: 1.6;
        }
        .form-foot a { color: var(--muted); text-decoration: none; border-bottom: 1px solid var(--line-2); }
        .form-foot a:hover { color: var(--amber); border-color: var(--amber); }

        /* ---------- Responsive ---------- */
        @media (max-width: 900px) {
            body.auth-body { grid-template-columns: 1fr; }
            .panel-left {
                padding: 36px 28px 28px;
                border-right: none;
                border-bottom: 1px solid var(--line);
            }
            .headline h2 { font-size: 34px; }
            .headline p { display: none; }
            .footnote { padding-top: 18px; }
            .panel-right { padding: 36px 28px 48px; }
        }

        @media (max-width: 480px) {
            .panel-left { padding: 28px 20px 22px; }
            .panel-right { padding: 28px 20px 40px; }
            .headline h2 { font-size: 28px; }
            .form-head h3 { font-size: 24px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                transition-duration: .001ms !important;
                animation-duration: .001ms !important;
            }
        }
    </style>
</head>
<body class="auth-body">

    {{-- LEFT — editorial --}}
    <section class="panel-left">
        <div class="blueprint" aria-hidden="true"></div>
        <div class="corner-mark" aria-hidden="true"></div>

        <header class="brand">
            <h1>C1V1X</h1>
            <span>Construction ERP</span>
        </header>

        <div class="headline">
            <div class="kicker">Sign in</div>
            <h2>Build smarter.<br><em>Manage everything.</em></h2>
            <p>
                Projects, clients, inventory, purchases and accounts — one workspace
                designed for modern construction teams.
            </p>
        </div>

        <footer class="footnote">
            <span>&copy; {{ date('Y') }} C1V1X</span>
            <span class="status"><span class="dot"></span> All systems operational</span>
        </footer>
    </section>

    {{-- RIGHT — form --}}
    <section class="panel-right">
        <div class="form-wrap">

            <div class="form-head">
                <div class="eyebrow">Welcome back</div>
                <h3>Sign in to your workspace</h3>
                <p>Enter your credentials to continue.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>
                        @foreach ($errors->all() as $error)
                            <span>{{ $error }}</span>
                        @endforeach
                    </div>
                </div>
            @endif

            @if (session('status'))
                <div class="alert alert-success">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" class="form">
                @csrf

                <div class="field">
                    <label for="email">Email address</label>
                    <div class="input">
                        <i class="bi bi-envelope"></i>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="you@company.com"
                            required
                            autofocus
                            autocomplete="username"
                        >
                    </div>
                </div>

                <div class="field">
                    <div class="field-row">
                        <label for="password">Password</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="field-link">Forgot password?</a>
                        @endif
                    </div>
                    <div class="input">
                        <i class="bi bi-lock"></i>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            required
                            autocomplete="current-password"
                        >
                        <button type="button" class="eye" id="togglePassword" aria-label="Show password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <label class="remember">
                    <input type="checkbox" name="remember" id="remember">
                    <span>Keep me signed in on this device</span>
                </label>

                <button type="submit" class="submit">
                    <span>Sign in</span>
                    <i class="bi bi-arrow-right"></i>
                </button>
            </form>

            <div class="form-foot">
                Need access? <a href="#">Contact your administrator</a>.
            </div>

        </div>
    </section>

    <script>
        const toggle = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        toggle?.addEventListener('click', () => {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            toggle.querySelector('i').className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
            toggle.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
            passwordInput.focus();
        });
    </script>

</body>
</html>
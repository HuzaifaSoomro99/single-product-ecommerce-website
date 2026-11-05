<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#FFFFFF">
    <meta name="description" content="Secure administrator login for Electronics Store.">

    <title>Admin Login | Electronics Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #2563EB;
            --primary-hover: #1D4ED8;
            --heading: #0F172A;
            --text: #475569;
            --muted: #64748B;
            --border: #E2E8F0;
            --surface: #FFFFFF;
            --background: #F8FAFC;
            --success: #15803D;
        }

        * { box-sizing: border-box; }

        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
            font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: var(--text);
            background: var(--background);
        }

        .login-wrapper {
            flex: 1;
            display: grid;
            place-items: center;
            padding: 40px 16px 24px;
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            padding: 40px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        }

        .brand-mark {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            margin-bottom: 24px;
            color: #fff;
            background: var(--primary);
            border-radius: 12px;
        }

        .brand-mark svg { width: 26px; height: 26px; }

        .eyebrow {
            margin-bottom: 8px;
            color: var(--primary);
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .login-title {
            margin-bottom: 8px;
            color: var(--heading);
            font-size: 1.75rem;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .login-subtitle {
            margin-bottom: 28px;
            color: var(--muted);
            font-size: 0.9rem;
            line-height: 1.6;
        }

        .form-label {
            margin-bottom: 6px;
            color: var(--heading);
            font-size: 0.85rem;
            font-weight: 600;
        }

        .form-control {
            min-height: 46px;
            padding: 10px 14px;
            color: var(--heading);
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 0.9rem;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .form-control::placeholder { color: #94A3B8; }

        .form-control:hover { border-color: #CBD5E1; }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .form-control.is-invalid { background-image: none; }

        .password-wrapper { position: relative; }

        .password-wrapper .form-control { padding-right: 48px; }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 6px;
            display: grid;
            place-items: center;
            width: 36px;
            height: 36px;
            padding: 0;
            transform: translateY(-50%);
            color: var(--muted);
            background: transparent;
            border: 0;
            border-radius: 6px;
        }

        .password-toggle:hover {
            color: var(--primary);
            background: var(--background);
        }

        .password-toggle svg { width: 18px; height: 18px; }

        .login-button {
            min-height: 48px;
            color: #fff;
            background: var(--primary);
            border: 1px solid var(--primary);
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            transition: background 0.15s ease, transform 0.15s ease;
        }

        .login-button:hover,
        .login-button:active {
            color: #fff;
            background: var(--primary-hover);
            border-color: var(--primary-hover);
        }

        .login-button:hover { transform: translateY(-1px); }

        .login-button:disabled {
            opacity: 0.75;
            cursor: wait;
        }

        .security-note {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-top: 20px;
            color: var(--muted);
            font-size: 0.78rem;
        }

        .security-note svg {
            width: 15px;
            height: 15px;
            flex-shrink: 0;
            color: var(--success);
        }

        .alert {
            border-radius: 8px;
            font-size: 0.85rem;
            border-color: #FECACA;
            background-color: #FEF2F2;
            color: #991B1B;
        }

        .login-footer {
            padding: 16px;
            color: var(--muted);
            font-size: 0.75rem;
            text-align: center;
        }

        @media (max-width: 575.98px) {
            .login-wrapper { padding: 20px 12px; }
            .login-card { padding: 24px 18px; border-radius: 12px; }
            .brand-mark { width: 44px; height: 44px; margin-bottom: 20px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>

<body>
    <main class="login-wrapper">
        <section class="login-card" aria-labelledby="login-title">
            <div class="brand-mark" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="13" rx="2"/>
                    <path d="M8 21h8M12 17v4M7 8h10M7 12h6"/>
                </svg>
            </div>

            <p class="eyebrow">Electronics Store</p>
            <h1 id="login-title" class="login-title">Welcome back</h1>
            <p class="login-subtitle">
                Sign in to your administrator account to manage your store.
            </p>

            @if ($errors->any())
                <div class="alert alert-danger d-flex align-items-start gap-2 mb-4"
                     role="alert" aria-live="polite">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round"
                         stroke-linejoin="round" class="flex-shrink-0 mt-1"
                         aria-hidden="true">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 8v4M12 16h.01"/>
                    </svg>
                    <div>
                        <div class="fw-semibold mb-1">Unable to sign in</div>
                        {{ $errors->first() }}
                    </div>
                </div>
            @endif

            <form id="adminLoginForm"
                  method="POST"
                  action="{{ route('admin.login.submit') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="admin@example.com"
                        value="{{ old('email') }}"
                        autocomplete="username"
                        autocapitalize="none"
                        spellcheck="false"
                        required
                        autofocus
                        @if ($errors->has('email'))
                            aria-invalid="true" aria-describedby="emailError"
                        @endif
                    >
                    @error('email')
                        <div id="emailError" class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <div class="password-wrapper">
                        <input
                            id="password"
                            name="password"
                            type="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                            @if ($errors->has('password'))
                                aria-invalid="true" aria-describedby="passwordError"
                            @endif
                        >
                        <button class="password-toggle" type="button"
                                id="togglePassword" aria-label="Show password"
                                aria-controls="password" aria-pressed="false">
                            <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round"
                                 aria-hidden="true">
                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <div id="passwordError" class="invalid-feedback d-block">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button id="loginButton"
                        class="btn login-button w-100 d-flex align-items-center justify-content-center gap-2"
                        type="submit">
                    <span id="buttonText">Sign In to Dashboard</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round"
                         stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </button>
            </form>

            <div class="security-note">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round"
                     aria-hidden="true">
                    <rect x="4" y="10" width="16" height="11" rx="2"/>
                    <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                </svg>
                Secure administrator access
            </div>
        </section>
    </main>

    <footer class="login-footer">
        &copy; {{ date('Y') }} Electronics Store. All rights validation. All rights reserved.
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const passwordInput = document.getElementById('password');
            const togglePassword = document.getElementById('togglePassword');
            const eyeIcon = document.getElementById('eyeIcon');
            const loginForm = document.getElementById('adminLoginForm');
            const loginButton = document.getElementById('loginButton');
            const buttonText = document.getElementById('buttonText');

            const eyeOpen = `
                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
                <circle cx="12" cy="12" r="3"/>
            `;

            const eyeClosed = `
                <path d="m3 3 18 18"/>
                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                <path d="M9.9 5.2A11 11 0 0 1 12 5c6.4 0 10 7 10 7a15.7 15.7 0 0 1-3 3.8"/>
                <path d="M6.6 6.6C3.7 8.4 2 12 2 12s3.6 7 10 7c1.2 0 2.3-.3 3.3-.7"/>
            `;

            togglePassword.addEventListener('click', function () {
                const showPassword = passwordInput.type === 'password';

                passwordInput.type = showPassword ? 'text' : 'password';
                eyeIcon.innerHTML = showPassword ? eyeClosed : eyeOpen;
                togglePassword.setAttribute(
                    'aria-label',
                    showPassword ? 'Hide password' : 'Show password'
                );
                togglePassword.setAttribute('aria-pressed', String(showPassword));
            });

            loginForm.addEventListener('submit', function (event) {
                if (!loginForm.checkValidity()) {
                    event.preventDefault();
                    loginForm.reportValidity();
                    return;
                }

                loginButton.disabled = true;
                buttonText.textContent = 'Signing in...';
            });
        });
    </script>
</body>
</html>
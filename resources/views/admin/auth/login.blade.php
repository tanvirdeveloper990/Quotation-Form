<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | {{ config('app.name') }}</title>

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700&family=Source+Sans+Pro:wght@400;600;700&family=Hind+Siliguri:wght@400;500;600&display=swap">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('admin/') }}/plugins/fontawesome-free/css/all.min.css">
    <!-- icheck bootstrap -->
    <link rel="stylesheet" href="{{ asset('admin/') }}/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('admin/') }}/dist/css/adminlte.min.css">

    <style>
        /* Same universal palette as the dashboard theme — keep these two
           files in sync so the login screen and admin panel feel like one
           product, no matter which website this admin sits in front of. */
        :root {
            --adm-primary-900: #171E3F;
            --adm-primary-700: #29337A;
            --adm-primary-600: #3F4FB0;
            --adm-primary-400: #7C89DA;
            --adm-surface-100: #EEF1FA;
            --adm-ink-900: #1A1D29;
            --adm-ink-500: #64708A;
            --adm-accent-500: #F59E0B;
            --adm-white: #FFFFFF;
            --adm-danger-500: #DC2626;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            height: 100%;
        }

        body {
            font-family: 'Source Sans Pro', sans-serif;
            color: var(--adm-ink-900);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            background: linear-gradient(160deg, var(--adm-primary-900) 0%, var(--adm-primary-700) 48%, var(--adm-primary-600) 100%);
        }

        .bn {
            font-family: 'Hind Siliguri', 'Source Sans Pro', sans-serif;
        }

        /* ===== Geometric triangle field — a neutral motif that pairs with
           any brand, since it carries no logo or industry-specific shape ===== */
        .geo-field {
            position: absolute;
            inset: 0;
            z-index: 0;
            overflow: hidden;
        }

        .geo-field span {
            position: absolute;
            display: block;
            background: rgba(255, 255, 255, 0.05);
            clip-path: polygon(50% 0%, 0% 100%, 100% 100%);
        }

        .geo-field span:nth-child(1) {
            width: 420px;
            top: -120px;
            left: -90px;
            transform: rotate(12deg);
            background: rgba(255, 255, 255, .06);
        }

        .geo-field span:nth-child(2) {
            width: 300px;
            bottom: -80px;
            left: 8%;
            transform: rotate(-18deg);
            background: rgba(255, 255, 255, .045);
        }

        .geo-field span:nth-child(3) {
            width: 260px;
            top: 12%;
            right: 6%;
            transform: rotate(160deg);
            background: rgba(255, 255, 255, .05);
        }

        .geo-field span:nth-child(4) {
            width: 500px;
            bottom: -160px;
            right: -140px;
            transform: rotate(200deg);
            background: rgba(255, 255, 255, .04);
        }

        .geo-field span:nth-child(5) {
            width: 200px;
            top: 55%;
            left: 46%;
            transform: rotate(60deg);
            background: rgba(255, 255, 255, .03);
        }

        /* One deliberate motion moment: a slow sheen that sweeps the whole field */
        .geo-field::after {
            content: "";
            position: absolute;
            top: -50%;
            left: -60%;
            width: 60%;
            height: 200%;
            background: linear-gradient(100deg, transparent, rgba(255, 255, 255, .06), transparent);
            animation: sheen-sweep 9s ease-in-out infinite;
        }

        @keyframes sheen-sweep {
            0% {
                transform: translateX(0) rotate(8deg);
            }

            50% {
                transform: translateX(220%) rotate(8deg);
            }

            100% {
                transform: translateX(0) rotate(8deg);
            }
        }

        /* Soft drifting accent marks — purely decorative, brand‑agnostic */
        .care-mark {
            position: absolute;
            z-index: 0;
            opacity: .16;
            color: var(--adm-white);
        }

        .care-mark.pulse {
            top: 14%;
            left: 12%;
            width: 86px;
            animation: drift-a 7s ease-in-out infinite;
        }

        .care-mark.cross {
            bottom: 16%;
            right: 10%;
            width: 46px;
            animation: drift-b 8s ease-in-out infinite;
        }

        .care-mark.cross-sm {
            top: 20%;
            right: 18%;
            width: 26px;
            animation: drift-a 6.5s ease-in-out infinite;
        }

        @keyframes drift-a {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-14px);
            }
        }

        @keyframes drift-b {

            0%,
            100% {
                transform: translateY(0) rotate(0deg);
            }

            50% {
                transform: translateY(12px) rotate(6deg);
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .geo-field::after,
            .care-mark {
                animation: none;
            }
        }

        /* ===== Card ===== */
        .login-card {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 400px;
            margin: 24px;
            background: var(--adm-white);
            border-radius: 16px;
            box-shadow: 0 24px 60px rgba(23, 30, 63, .35);
            padding: 40px 36px 34px;
        }

        .brand-row {
            display: flex;
            align-items: center;
            gap: 12px;
            justify-content: center;
            margin-bottom: 22px;
        }

        .brand-mark {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            border: 2px solid var(--adm-primary-600);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .brand-mark svg {
            width: 24px;
            height: 24px;
        }

        .brand-name {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 1.15rem;
            line-height: 1.1;
            color: var(--adm-primary-900);
        }

        .brand-name small {
            display: block;
            font-family: 'Source Sans Pro', sans-serif;
            font-weight: 600;
            font-size: .68rem;
            letter-spacing: .04em;
            color: var(--adm-ink-500);
        }

        h2 {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 1.3rem;
            text-align: center;
            margin-bottom: 4px;
            color: var(--adm-ink-900);
        }

        .sub {
            text-align: center;
            color: var(--adm-ink-500);
            font-size: .92rem;
            margin-bottom: 24px;
        }

        #bn-helper {
            display: none;
            background: var(--adm-surface-100);
            border-left: 3px solid var(--adm-primary-600);
            color: var(--adm-primary-900);
            padding: 10px 14px;
            border-radius: 6px;
            font-size: .9rem;
            margin-bottom: 16px;
        }

        .field {
            margin-bottom: 16px;
        }

        .field label {
            display: block;
            font-size: .82rem;
            font-weight: 600;
            color: var(--adm-ink-900);
            margin-bottom: 6px;
        }

        .input-group {
            border: 1.5px solid #DDE1EE;
            border-radius: 8px;
            overflow: hidden;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .input-group:focus-within {
            border-color: var(--adm-primary-600);
            box-shadow: 0 0 0 3px rgba(63, 79, 176, .12);
        }

        .input-group .form-control {
            border: none;
            box-shadow: none;
            padding: 10px 14px;
            font-size: .96rem;
        }

        .input-group .form-control:focus {
            box-shadow: none;
        }

        .input-group-text {
            background: var(--adm-white);
            border: none;
            color: var(--adm-ink-500);
            cursor: default;
        }

        .input-group-text.toggle-pass {
            cursor: pointer;
            transition: color .15s ease;
        }

        .input-group-text.toggle-pass:hover {
            color: var(--adm-primary-600);
        }

        .form-control.is-invalid {
            border-color: var(--adm-danger-500);
        }

        .text-danger {
            font-size: .82rem;
        }

        .row-flex {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 4px 0 22px;
        }

        /* ---- Custom styled checkbox (replaces the unstyled icheck markup) ---- */
        .rn-checkbox {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-size: .88rem;
            color: var(--adm-ink-500);
            user-select: none;
        }

        .rn-checkbox input[type="checkbox"] {
            position: absolute;
            opacity: 0;
            width: 18px;
            height: 18px;
            margin: 0;
            cursor: pointer;
        }

        .rn-checkbox .box {
            position: relative;
            width: 18px;
            height: 18px;
            border: 1.5px solid #C9CEE0;
            border-radius: 5px;
            flex-shrink: 0;
            transition: background .15s ease, border-color .15s ease;
        }

        .rn-checkbox .box::after {
            content: "";
            position: absolute;
            left: 5px;
            top: 1px;
            width: 5px;
            height: 9px;
            border: solid #fff;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
            opacity: 0;
            transition: opacity .1s ease;
        }

        .rn-checkbox input:checked~.box {
            background: var(--adm-primary-600);
            border-color: var(--adm-primary-600);
        }

        .rn-checkbox input:checked~.box::after {
            opacity: 1;
        }

        .rn-checkbox input:focus-visible~.box {
            box-shadow: 0 0 0 3px rgba(63, 79, 176, .18);
        }

        .btn-primary {
            width: 100%;
            background: var(--adm-primary-600);
            border: none;
            padding: 12px;
            font-weight: 600;
            font-size: 1rem;
            border-radius: 8px;
            transition: background .15s ease, transform .1s ease;
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background: var(--adm-primary-700);
        }

        .btn-primary:active {
            transform: scale(.99);
        }

        .foot-note {
            text-align: center;
            margin-top: 20px;
            font-size: .8rem;
            color: var(--adm-ink-500);
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 32px 22px 28px;
            }
        }
    </style>
</head>

<body class="hold-transition">

    <div class="geo-field" aria-hidden="true">
        <span></span><span></span><span></span><span></span><span></span>
    </div>

    <!-- Decorative watermarks -->
    <svg class="care-mark pulse" viewBox="0 0 100 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path d="M0,20 L28,20 L34,4 L42,36 L50,10 L56,20 L100,20" stroke="currentColor" stroke-width="3"
            stroke-linecap="round" stroke-linejoin="round" />
    </svg>
    <svg class="care-mark cross" viewBox="0 0 40 40" fill="currentColor" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <rect x="16" y="0" width="8" height="40" rx="2" />
        <rect x="0" y="16" width="40" height="8" rx="2" />
    </svg>
    <svg class="care-mark cross-sm" viewBox="0 0 40 40" fill="currentColor" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <rect x="16" y="0" width="8" height="40" rx="2" />
        <rect x="0" y="16" width="40" height="8" rx="2" />
    </svg>

    <div class="login-card">
        <div class="brand-row">
            <div class="brand-mark">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M12 21s-7.5-4.6-10-9.2C.5 8.4 2.4 5 6 5c2 0 3.4 1 4.5 2.4C11.6 6 13 5 15 5c3.6 0 5.5 3.4 4 6.8C19.5 16.4 12 21 12 21z"
                        fill="#F59E0B" />
                    <path d="M3 12h4l2-4 3 8 2-5 1.5 1H21" stroke="#3F4FB0" stroke-width="1.6" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </div>
            <div class="brand-name">
                {{ config('app.name') }}
                <small class="bn">অ্যাডমিন প্যানেল</small>
            </div>
        </div>

        <h2>Admin Sign In</h2>
        <p class="sub bn">চালিয়ে যেতে আপনার ইমেইল ও পাসওয়ার্ড দিন।</p>

        <div id="bn-helper" class="bn"></div>

        <form method="POST" action="{{ route('admin.login') }}" id="login-form">
            @csrf

            <div class="field">
                <label for="email">Email</label>
                <div class="input-group">
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror" placeholder="you@example.com"
                        autocomplete="username" autofocus required>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="fas fa-envelope"></span></div>
                    </div>
                </div>
                @error('email')
                    <span class="text-danger d-block mt-1">{{ $message }}</span>
                @enderror
            </div>

            <div class="field">
                <label for="password">Password</label>
                <div class="input-group">
                    <input type="password" id="password" name="password"
                        class="form-control @error('password') is-invalid @enderror" placeholder="••••••••"
                        autocomplete="current-password" required>
                    <div class="input-group-append">
                        <div class="input-group-text toggle-pass" id="toggle-pass" role="button"
                            aria-label="Show password" tabindex="0">
                            <span class="fas fa-eye"></span>
                        </div>
                    </div>
                </div>
                @error('password')
                    <span class="text-danger d-block mt-1">{{ $message }}</span>
                @enderror
            </div>

            <div class="row-flex">
                <label class="rn-checkbox">
                    <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    <span class="box"></span>
                    <span>Remember me</span>
                </label>
            </div>

            <button type="submit" class="btn btn-primary">Sign In</button>
        </form>

        <div class="foot-note bn">গোপনীয়তা ও নিরাপত্তা আমাদের অগ্রাধিকার</div>
    </div>

    <!-- jQuery -->
    <script src="{{ asset('admin/') }}/plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="{{ asset('admin/') }}/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="{{ asset('admin/') }}/dist/js/adminlte.min.js"></script>

    <script>
        const helper = document.getElementById('bn-helper');
        const emailField = document.getElementById('email');
        const passField = document.getElementById('password');
        let helperShown = false;

        function showHelper() {
            if (helperShown) return;
            helperShown = true;
            helper.textContent = 'অনুগ্রহ করে আপনার ইমেইল ও পাসওয়ার্ড দিয়ে লগইন করুন।';
            helper.style.display = 'block';
        }

        emailField.addEventListener('focus', showHelper);
        passField.addEventListener('focus', showHelper);

        // Show / hide password
        const togglePass = document.getElementById('toggle-pass');
        togglePass.addEventListener('click', () => {
            const isHidden = passField.type === 'password';
            passField.type = isHidden ? 'text' : 'password';
            togglePass.querySelector('span').classList.toggle('fa-eye');
            togglePass.querySelector('span').classList.toggle('fa-eye-slash');
            togglePass.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
        });
        togglePass.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                togglePass.click();
            }
        });
    </script>
</body>

</html>
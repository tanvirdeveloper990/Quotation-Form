@extends('admin.layouts.app')

@section('title')
    Update Password
@endsection

@section('css')
    <style>
        /* ===== Update Password — themed to match Regent Nursing Home Care site ===== */

        @keyframes rn-settings-in {
            from {
                opacity: 0;
                transform: translateY(18px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .settings-header {
            background: linear-gradient(135deg, var(--rn-teal-700), var(--rn-teal-900));
            border-radius: 16px;
            padding: 28px 32px;
            color: #fff;
            margin-bottom: 24px;
            box-shadow: 0 10px 28px rgba(10, 65, 71, .18);
            animation: rn-settings-in .5s ease both;
            position: relative;
            overflow: hidden;
        }

        .settings-header::after {
            content: "";
            position: absolute;
            right: -40px;
            top: -40px;
            width: 160px;
            height: 160px;
            background: rgba(225, 85, 79, .18);
            border-radius: 50%;
        }

        .settings-header h1 {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            margin: 0;
            font-size: 1.6rem;
        }

        .settings-header p {
            margin: 6px 0 0;
            color: rgba(255, 255, 255, .8);
            font-size: .92rem;
        }

        .settings-section {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(10, 65, 71, .08);
            margin-bottom: 22px;
            overflow: hidden;
            animation: rn-settings-in .55s ease both .1s;
        }

        .settings-section .card-header {
            background: linear-gradient(90deg, var(--rn-teal-600), var(--rn-teal-700)) !important;
            border: none !important;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 16px 22px;
        }

        .settings-section .card-header .icon-badge {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: rgba(255, 255, 255, .16);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: .95rem;
        }

        .settings-section .card-title {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 1.02rem;
            line-height: 1.3 !important;
        }

        .settings-section .card-body {
            padding: 28px;
            background: #fff;
        }

        .settings-section .form-group label {
            color: var(--rn-teal-900);
            font-weight: 600;
            font-size: .87rem;
            margin-bottom: 6px;
        }

        .settings-section .form-control {
            border: 1px solid #DCEBEA;
            border-radius: 9px;
            padding: 10px 14px;
            font-size: .92rem;
            transition: border-color .18s ease, box-shadow .18s ease;
            background: var(--rn-mint-50);
        }

        .settings-section .form-control:focus {
            border-color: var(--rn-teal-600);
            box-shadow: 0 0 0 3px rgba(20, 128, 138, .14);
            background: #fff;
        }

        .error-list {
            list-style: none;
            padding: 12px 16px;
            margin: 0 0 18px;
            background: #FDEDEC;
            border-left: 4px solid var(--rn-coral-500);
            border-radius: 8px;
            animation: rn-settings-in .3s ease both;
        }

        .error-list li {
            color: var(--rn-coral-600);
            font-size: .87rem;
        }

        /* ---- Password field with show/hide toggle ---- */
        .password-field {
            position: relative;
        }

        .password-field input {
            padding-right: 44px;
        }

        .password-toggle {
            position: absolute;
            right: 4px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            width: 36px;
            height: 36px;
            color: var(--rn-ink-500);
            cursor: pointer;
            transition: color .15s ease;
        }

        .password-toggle:hover {
            color: var(--rn-teal-600);
        }

        .password-hint {
            color: var(--rn-ink-500);
            font-size: .78rem;
            margin-top: 4px;
        }

        /* ---- Footer actions ---- */
        .settings-save-bar {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 16px 28px;
            border-top: 1px solid var(--rn-mint-100);
            background: #fff;
        }

        .btn-rn-save {
            background: linear-gradient(135deg, var(--rn-coral-500), var(--rn-coral-600)) !important;
            border: none !important;
            color: #fff !important;
            border-radius: 9px;
            padding: 10px 26px;
            font-weight: 600 !important;
            box-shadow: 0 6px 16px rgba(225, 85, 79, .3);
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .btn-rn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(225, 85, 79, .38);
            color: #fff !important;
        }

        .btn-rn-back {
            background: #fff !important;
            border: 1.5px solid var(--rn-teal-600) !important;
            color: var(--rn-teal-700) !important;
            border-radius: 9px;
            padding: 10px 22px;
            font-weight: 600 !important;
            transition: background .18s ease, transform .18s ease;
        }

        .btn-rn-back:hover {
            background: var(--rn-mint-100) !important;
            color: var(--rn-teal-900) !important;
            transform: translateY(-2px);
        }
    </style>
@endsection

@section('content')

    <section class="content py-4">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8 col-lg-7 m-auto">

                    <div class="settings-header">
                        <h1><i class="fas fa-key mr-2"></i>Update Password</h1>
                        <p>Keep your account secure with a strong, unique password.</p>
                    </div>

                    <div class="card settings-section">
                        <div class="card-header">
                            <span class="icon-badge"><i class="fas fa-shield-alt"></i></span>
                            <h3 class="card-title">Change Your Password</h3>
                        </div>

                        <form id="quickForm" action="{{ route('admin.change.password.update') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="card-body">

                                @if ($errors->any())
                                    <ul class="error-list">
                                        @foreach ($errors->all() as $error)
                                            <li><i class="fas fa-exclamation-circle mr-1"></i>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                @endif

                                <div class="form-group">
                                    <label for="current_password">Current Password</label>
                                    <div class="password-field">
                                        <input type="password"
                                            class="form-control @error('current_password') is-invalid @enderror"
                                            name="current_password" id="current_password" required>
                                        <button type="button" class="password-toggle" data-target="current_password">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    @error('current_password')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="new_password">New Password</label>
                                    <div class="password-field">
                                        <input type="password"
                                            class="form-control @error('new_password') is-invalid @enderror"
                                            name="new_password" id="new_password" required>
                                        <button type="button" class="password-toggle" data-target="new_password">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    <p class="password-hint mb-0">Use at least 8 characters, mixing letters, numbers &amp;
                                        symbols.</p>
                                    @error('new_password')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group mb-0">
                                    <label for="new_password_confirmation">Confirm New Password</label>
                                    <div class="password-field">
                                        <input type="password"
                                            class="form-control @error('new_password_confirmation') is-invalid @enderror"
                                            name="new_password_confirmation" id="new_password_confirmation" required>
                                        <button type="button" class="password-toggle"
                                            data-target="new_password_confirmation">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    @error('new_password_confirmation')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>
                            <!-- /.card-body -->

                            <div class="settings-save-bar">
                                <a href="{{ url()->previous() }}" class="btn btn-rn-back">
                                    <i class="fa fa-arrow-left mr-1"></i> Back
                                </a>
                                <button type="submit" class="btn btn-rn-save">
                                    <i class="fa fa-save mr-1"></i> Update
                                </button>
                            </div>
                        </form>
                    </div>
                    <!-- /.card -->
                </div>
            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </section>

@endsection

@section('script')
    <script>
        // Toggle show/hide for every password field on this page
        document.querySelectorAll('.password-toggle').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const input = document.getElementById(btn.getAttribute('data-target'));
                const icon = btn.querySelector('i');
                if (!input) return;

                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            });
        });
    </script>
@endsection

@php

    $setting = \App\Models\Setting::first();
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>

    <link rel="icon" href="{{ Storage::url($setting->favicon) }}" type="image/x-icon">


    <!-- Google Font: Source Sans Pro + Poppins for headings -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700&display=swap">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('admin/') }}/plugins/fontawesome-free/css/all.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <!-- Tempusdominus Bootstrap 4 -->
    <link rel="stylesheet"
        href="{{ asset('admin/') }}/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <!-- iCheck -->
    <link rel="stylesheet" href="{{ asset('admin/') }}/plugins/icheck-bootstrap/icheck-bootstrap.min.css">

    <!-- Select2 -->
    <link rel="stylesheet" href="{{ asset('admin/') }}/plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="{{ asset('admin/') }}/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">


    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('admin/') }}/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="{{ asset('admin/') }}/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="{{ asset('admin/') }}/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">

    <!-- JQVMap -->
    <link rel="stylesheet" href="{{ asset('admin/') }}/plugins/jqvmap/jqvmap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('admin/') }}/dist/css/adminlte.min.css">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="{{ asset('admin/') }}/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
    <!-- Daterange picker -->
    <link rel="stylesheet" href="{{ asset('admin/') }}/plugins/daterangepicker/daterangepicker.css">
    <!-- summernote -->
    <link rel="stylesheet" href="{{ asset('admin/') }}/plugins/summernote/summernote-bs4.min.css">
    <style>
        /* =========================================================
           UNIVERSAL ADMIN THEME
           A neutral, professional indigo/slate palette designed to
           sit comfortably in front of ANY brand or website — swap
           only the --adm-accent-* pair per‑project if you want a
           brand‑matching highlight color; everything else (surfaces,
           text, structure) stays consistent and professional.

           NOTE: the --rn-teal-* / --rn-coral-* / --rn-mint-* / --rn-ink-*
           variables below are the ones used by the Users, Roles and
           Quotations pages. They were referenced in those pages but
           never defined anywhere, which is why the colors looked broken.
           They are mapped onto the same --adm-* palette so everything
           in the admin panel now shares one consistent color system.
           ========================================================= */
        :root {
            --adm-primary-900: #171E3F;
            /* deep navy‑indigo — sidebar / darkest surfaces */
            --adm-primary-700: #29337A;
            /* mid navy‑indigo — gradients, headers */
            --adm-primary-600: #3F4FB0;
            /* core brand indigo — links, active states */
            --adm-primary-400: #7C89DA;
            /* soft indigo — icons, muted accents */
            --adm-surface-100: #EEF1FA;
            /* light indigo‑tinted surface */
            --adm-surface-50: #F7F8FC;
            /* app background */
            --adm-ink-900: #1A1D29;
            /* primary text */
            --adm-ink-500: #64708A;
            /* secondary / muted text */
            --adm-accent-500: #F59E0B;
            /* amber accent — CTAs, highlights */
            --adm-accent-600: #D97F06;
            --adm-success-500: #16A34A;
            --adm-danger-500: #DC2626;

            /* ---- Aliases used by Users / Roles / Quotations pages ---- */
            --rn-teal-900: #0F1533;
            --rn-teal-700: var(--adm-primary-700);
            --rn-teal-600: var(--adm-primary-600);
            --rn-teal-400: var(--adm-primary-400);
            --rn-coral-600: var(--adm-accent-600);
            --rn-coral-500: var(--adm-accent-500);
            --rn-mint-100: var(--adm-surface-100);
            --rn-mint-50: var(--adm-surface-50);
            --rn-ink-900: var(--adm-ink-900);
        }

        body.hold-transition.sidebar-mini.layout-fixed {
            background: var(--adm-surface-50);
            font-family: 'Source Sans Pro', sans-serif;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        .brand-text,
        .content-header h1 {
            font-family: 'Poppins', 'Source Sans Pro', sans-serif;
        }

        /* ---- Entrance animations ---- */
        @keyframes rn-fade-up {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes rn-fade-in {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .wrapper {
            animation: rn-fade-in .5s ease both;
        }

        .content-wrapper {
            animation: rn-fade-up .55s ease both;
        }

        @media (prefers-reduced-motion: reduce) {

            .wrapper,
            .content-wrapper,
            .small-box,
            .card {
                animation: none !important;
            }
        }

        /* ---- Top navbar ---- */
        .main-header.navbar {
            background: #ffffff !important;
            border-bottom: 1px solid var(--adm-surface-100);
            box-shadow: 0 2px 10px rgba(23, 30, 63, .05);
        }

        .main-header .nav-link {
            color: var(--adm-primary-900) !important;
            transition: color .15s ease, transform .15s ease;
        }

        .main-header .nav-link:hover {
            color: var(--adm-primary-600) !important;
            transform: translateY(-1px);
        }

        .user-menu img.user-image {
            transition: box-shadow .2s ease;
        }

        .user-menu:hover img.user-image {
            box-shadow: 0 0 0 3px rgba(63, 79, 176, .25);
        }

        .user-menu .user-header.bg-cyan {
            background: linear-gradient(135deg, var(--adm-primary-700), var(--adm-primary-900)) !important;
        }

        .dropdown-menu {
            border: none;
            border-radius: 12px;
            box-shadow: 0 12px 32px rgba(23, 30, 63, .18);
            overflow: hidden;
            animation: rn-fade-up .18s ease both;
        }

        /* ---- Sidebar ---- */
        .main-sidebar,
        .main-sidebar::before {
            background: linear-gradient(180deg, var(--adm-primary-900) 0%, #0D1130 100%) !important;
        }

        .brand-link {
            background: rgba(0, 0, 0, .18);
            border-bottom: 1px solid rgba(255, 255, 255, .08) !important;
            transition: background .2s ease;
        }

        .brand-link:hover {
            background: rgba(0, 0, 0, .28);
        }

        .brand-image {
            transition: transform .3s ease;
        }

        .brand-link:hover .brand-image {
            transform: rotate(8deg) scale(1.05);
        }

        .brand-link .brand-text {
            color: #ffffff !important;
            font-weight: 600;
        }

        .sidebar a {
            color: rgba(255, 255, 255, .85);
        }

        .nav-sidebar>.nav-item>.nav-link {
            border-radius: 8px;
            margin: 3px 8px;
            width: calc(100% - 16px);
            color: rgba(255, 255, 255, .82) !important;
            transition: background-color .18s ease, color .18s ease, padding-left .18s ease;
            position: relative;
        }

        .nav-sidebar>.nav-item>.nav-link:hover,
        .nav-sidebar .nav-treeview>.nav-item>.nav-link:hover {
            background-color: rgba(124, 137, 218, .18) !important;
            color: #ffffff !important;
            padding-left: 1.1rem;
        }

        .nav-sidebar>.nav-item>.nav-link.active,
        .nav-sidebar .nav-treeview>.nav-item>.nav-link.active {
            background: var(--adm-primary-600) !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(63, 79, 176, .4);
        }

        .nav-sidebar>.nav-item>.nav-link.active::before {
            content: "";
            position: absolute;
            left: -8px;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 60%;
            background: var(--adm-accent-500);
            border-radius: 4px;
        }

        .nav-sidebar .nav-icon {
            color: var(--adm-primary-400);
            transition: color .18s ease, transform .18s ease;
        }

        .nav-sidebar>.nav-item>.nav-link:hover .nav-icon {
            transform: scale(1.15);
        }

        .nav-sidebar>.nav-item>.nav-link.active .nav-icon,
        .nav-sidebar>.nav-item>.nav-link:hover .nav-icon {
            color: #ffffff;
        }

        .nav-sidebar .nav-treeview {
            background: rgba(0, 0, 0, .15);
            border-radius: 8px;
            margin: 0 8px;
        }

        .nav-sidebar .nav-treeview>.nav-item>.nav-link {
            margin: 2px 4px;
            width: calc(100% - 8px);
            transition: background-color .18s ease, padding-left .18s ease;
        }

        /* ---- Footer ---- */
        .main-footer {
            background: #ffffff;
            border-top: 1px solid var(--adm-surface-100);
            color: var(--adm-ink-500);
        }

        .main-footer a {
            color: var(--adm-primary-600);
            transition: color .15s ease;
        }

        .main-footer a:hover {
            color: var(--adm-accent-500);
        }

        /* ---- Content header ---- */
        .content-header {
            position: relative;
            padding-bottom: 4px;
        }

        .content-header h1 {
            color: var(--adm-primary-900);
            font-weight: 700;
            position: relative;
            display: inline-block;
        }

        .content-header h1::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -6px;
            width: 42px;
            height: 4px;
            border-radius: 4px;
            background: linear-gradient(90deg, var(--adm-accent-500), var(--adm-primary-600));
        }

        .breadcrumb-item a {
            color: var(--adm-primary-600);
            transition: color .15s ease;
        }

        .breadcrumb-item a:hover {
            color: var(--adm-accent-500);
        }

        .breadcrumb-item.active {
            color: var(--adm-ink-500);
        }

        /* ---- Cards ---- */
        .card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(23, 30, 63, .08);
            transition: box-shadow .25s ease, transform .25s ease;
            animation: rn-fade-up .5s ease both;
        }

        .card:hover {
            box-shadow: 0 10px 28px rgba(23, 30, 63, .14);
        }

        .nav-link.active {
            background-color: var(--adm-primary-600) !important;
        }

        .switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 34px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            -webkit-transition: .4s;
            transition: .4s;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            -webkit-transition: .4s;
            transition: .4s;
        }

        input:checked+.slider {
            background-color: var(--adm-accent-500);
        }

        input:focus+.slider {
            box-shadow: 0 0 1px var(--adm-accent-500);
        }

        input:checked+.slider:before {
            -webkit-transform: translateX(26px);
            -ms-transform: translateX(26px);
            transform: translateX(26px);
        }

        /* Rounded sliders */
        .slider.round {
            border-radius: 34px;
        }

        .slider.round:before {
            border-radius: 50%;
        }

        /* Remove outline from confirm button */
        .swal2-confirm {
            outline: none !important;
        }

        .swal2-confirm:focus {
            outline: none !important;
        }

        .buttons-csv,
        .buttons-print {
            background: var(--adm-success-500);
            border: none;
            margin-right: 2px;
            border-radius: 0px;
        }

        .card-header,
        .btn-info {
            background: var(--adm-primary-900) linear-gradient(180deg, var(--adm-primary-700), var(--adm-primary-900)) repeat-x !important;
            color: #fff;
            border-color: var(--adm-primary-900) !important;
        }

        .card-title {
            line-height: 2;
        }

        .btn-success {
            color: #fff;
            background-color: var(--adm-accent-500) !important;
            border-color: var(--adm-accent-500) !important;
            box-shadow: none;
        }

        .btn {
            font-weight: 500 !important;
            font-size: 0.9rem !important;
        }

        /* ---- Dashboard stat cards ---- */
        @keyframes rn-float {

            0%,
            100% {
                transform: translateY(0) rotate(0deg);
            }

            50% {
                transform: translateY(-6px) rotate(4deg);
            }
        }

        @keyframes rn-card-in {
            from {
                opacity: 0;
                transform: translateY(22px) scale(.97);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .small-box {
            border-radius: 16px !important;
            overflow: hidden;
            box-shadow: 0 8px 22px rgba(23, 30, 63, .14);
            position: relative;
            transition: transform .28s ease, box-shadow .28s ease;
            animation: rn-card-in .5s ease both;
        }

        /* staggered entrance for the 4 dashboard cards */
        .row>.col-lg-3:nth-child(1) .small-box {
            animation-delay: .05s;
        }

        .row>.col-lg-3:nth-child(2) .small-box {
            animation-delay: .15s;
        }

        .row>.col-lg-3:nth-child(3) .small-box {
            animation-delay: .25s;
        }

        .row>.col-lg-3:nth-child(4) .small-box {
            animation-delay: .35s;
        }

        .small-box:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 34px rgba(23, 30, 63, .22);
        }

        .small-box::after {
            content: "";
            position: absolute;
            top: 0;
            left: -60%;
            width: 40%;
            height: 100%;
            background: linear-gradient(100deg, transparent, rgba(255, 255, 255, .16), transparent);
            transform: skewX(-20deg);
            transition: left .6s ease;
            pointer-events: none;
        }

        .small-box:hover::after {
            left: 130%;
        }

        .small-box .inner h3 {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            letter-spacing: .2px;
        }

        .small-box .inner p {
            font-weight: 500;
            opacity: .95;
        }

        .small-box .icon {
            opacity: .35;
            transition: transform .35s ease, opacity .35s ease;
        }

        .small-box:hover .icon {
            opacity: .5;
            animation: rn-float 1.8s ease-in-out infinite;
        }

        .small-box .small-box-footer {
            background: rgba(0, 0, 0, .12) !important;
            color: #fff !important;
            transition: background .2s ease, letter-spacing .2s ease;
        }

        .small-box .small-box-footer:hover {
            background: rgba(0, 0, 0, .24) !important;
            color: #fff !important;
            letter-spacing: .4px;
        }

        /* Four stat‑card variants — all drawn from the same primary/accent
           family so they read as one coherent set, on any site. */
        .stat-card-teal-dark {
            background: linear-gradient(135deg, var(--adm-primary-700), var(--adm-primary-900)) !important;
            color: #fff !important;
        }

        .stat-card-teal {
            background: linear-gradient(135deg, var(--adm-primary-600), var(--adm-primary-700)) !important;
            color: #fff !important;
        }

        .stat-card-teal-light {
            background: linear-gradient(135deg, var(--adm-primary-400), var(--adm-primary-600)) !important;
            color: #fff !important;
        }

        .stat-card-coral {
            background: linear-gradient(135deg, var(--adm-accent-500), var(--adm-accent-600)) !important;
            color: #fff !important;
        }
    </style>
    @yield('css')



</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i
                            class="fas fa-bars"></i></a>
                </li>
            </ul>


            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">


                <li class="nav-item">
                    <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                        <i class="fas fa-expand-arrows-alt"></i>
                    </a>
                </li>

                <li class="nav-item dropdown user-menu">
                    <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                        <img src="{{ Storage::url(Auth::guard('admin')->user()->image) }}"
                            class="user-image img-circle elevation-2" alt="User Image">
                        <span class="d-none d-md-inline">{{ Auth::guard('admin')->user()->name ?? 'Admin' }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                        <!-- User image -->
                        <li class="user-header bg-cyan">
                            <img src="{{ Storage::url(Auth::guard('admin')->user()->image) }}"
                                class="img-circle elevation-2" alt="User Image">
                            <p>
                                {{ Auth::guard('admin')->user()->name ?? 'Admin' }}
                                <small>Member since
                                    {{ Auth::guard('admin')->user()->created_at->format('M Y') }}</small>
                            </p>
                        </li>
                        <!-- Menu Body -->
                        <li class="user-body">
                            <div class="row text-center">
                                <div class="col-12">
                                    <a href="{{ route('admin.profile.settings') }}">Profile Settings</a>
                                </div>
                                <div class="col-12 mt-2">
                                    <a href="{{ route('admin.change.password') }}">Change Password</a>
                                </div>
                            </div>
                        </li>
                        <!-- Menu Footer-->
                        <li class="user-footer">
                            <a href="{{ route('admin.logout') }}" class="btn btn-default btn-flat float-right"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                Logout
                            </a>
                            <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </li>


            </ul>
        </nav>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        @include('admin.layouts.sidebar')


        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">

            @yield('content')
        </div>
        <!-- /.content-wrapper -->
        <footer class="main-footer">
            <strong>Copyright &copy; {{ date('Y') }} <a target="_blank" href="https://nexabyteit.com">Nexabyte
                    IT</a>.</strong> All rights reserved.
        </footer>

        <!-- Control Sidebar -->
        <aside class="control-sidebar control-sidebar-dark">
            <!-- Control sidebar content goes here -->
        </aside>
        <!-- /.control-sidebar -->
    </div>
    <!-- ./wrapper -->

    <!-- jQuery -->
    <script src="{{ asset('admin/') }}/plugins/jquery/jquery.min.js"></script>
    <!-- jQuery UI 1.11.4 -->
    <script src="{{ asset('admin/') }}/plugins/jquery-ui/jquery-ui.min.js"></script>
    <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
    <script>
        $.widget.bridge('uibutton', $.ui.button)
    </script>
    <!-- Bootstrap 4 -->
    <script src="{{ asset('admin/') }}/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- ChartJS -->
    <script src="{{ asset('admin/') }}/plugins/chart.js/Chart.min.js"></script>
    <!-- Sparkline -->
    <script src="{{ asset('admin/') }}/plugins/sparklines/sparkline.js"></script>
    <!-- JQVMap -->
    <script src="{{ asset('admin/') }}/plugins/jqvmap/jquery.vmap.min.js"></script>
    <script src="{{ asset('admin/') }}/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
    <!-- jQuery Knob Chart -->
    <script src="{{ asset('admin/') }}/plugins/jquery-knob/jquery.knob.min.js"></script>
    <!-- daterangepicker -->
    <script src="{{ asset('admin/') }}/plugins/moment/moment.min.js"></script>
    <script src="{{ asset('admin/') }}/plugins/daterangepicker/daterangepicker.js"></script>
    <!-- Tempusdominus Bootstrap 4 -->
    <script src="{{ asset('admin/') }}/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
    <!-- Summernote -->
    <script src="{{ asset('admin/') }}/plugins/summernote/summernote-bs4.min.js"></script>
    <!-- overlayScrollbars -->
    <script src="{{ asset('admin/') }}/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
    <!-- jquery-validation -->
    <script src="{{ asset('admin/') }}/plugins/jquery-validation/jquery.validate.min.js"></script>
    <script src="{{ asset('admin/') }}/plugins/jquery-validation/additional-methods.min.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Select2 -->
    <script src="{{ asset('admin/') }}/plugins/select2/js/select2.full.min.js"></script>


    <!-- DataTables  & Plugins -->
    <script src="{{ asset('admin/') }}/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="{{ asset('admin/') }}/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="{{ asset('admin/') }}/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="{{ asset('admin/') }}/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
    <script src="{{ asset('admin/') }}/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
    <script src="{{ asset('admin/') }}/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
    <script src="{{ asset('admin/') }}/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
    <script src="{{ asset('admin/') }}/plugins/datatables-buttons/js/buttons.print.min.js"></script>
    <script src="{{ asset('admin/') }}/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>

    <!-- AdminLTE App -->
    <script src="{{ asset('admin/') }}/dist/js/adminlte.js"></script>
    <!-- AdminLTE for demo purposes -->
    <script src="{{ asset('admin/') }}/dist/js/demo.js"></script>
    <!-- AdminLTE dashboard demo (This is only for demo purposes) -->
    <script src="{{ asset('admin/') }}/dist/js/pages/dashboard.js"></script>
    <script>
        $(function() {
            $('#quickForm').validate({
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.form-group').append(error);
                },
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass('is-invalid');
                }
            });
        });
    </script>
    @if (session('success'))
        <script>
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });
        </script>
    @endif
    @if (session('error'))
        <script>
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: "{{ session('error') }}",
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });
        </script>
    @endif

    <script>
        $(function() {

            //Initialize Select2 Elements
            $('.select2').select2()

            //Initialize Select2 Elements
            $('.select2bs4').select2({
                theme: 'bootstrap4'
            })

            $("#example1").DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
                "buttons": ["csv", "print"]
            }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
            $('#example2').DataTable({
                "paging": true,
                "lengthChange": false,
                "searching": false,
                "ordering": true,
                "info": true,
                "autoWidth": false,
                "responsive": true,
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('.delete-btn').on('click', function(e) {
                e.preventDefault();
                var itemId = $(this).data('id');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you really want to delete this item?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'No, cancel',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#delete-form-' + itemId).submit();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Not Deleted!',
                            text: 'You have cancelled the deletion.'
                        });
                    }
                });


            });
        });
    </script>

    {{-- Welcome toast + voice announcement (shows once, right after admin login) --}}
    @include('admin.partials.welcome-toast')

    {{-- Per-page Vite / Vue assets (used by the Quotation create/edit pages) --}}
    @yield('vite')

    @yield('script')



</body>

</html>
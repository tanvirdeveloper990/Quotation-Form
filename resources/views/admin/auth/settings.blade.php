@extends('admin.layouts.app')

@section('title')
    Profile Setting
@endsection

@section('css')
    <style>
        /* ===== Profile Settings — themed to match Regent Nursing Home Care site ===== */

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

        /* ---- Avatar uploader ---- */
        .avatar-uploader {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 18px;
            border: 1.5px dashed #CDE7E5;
            border-radius: 14px;
            background: var(--rn-mint-50);
            transition: border-color .2s ease, background .2s ease;
        }

        .avatar-uploader:hover {
            border-color: var(--rn-teal-400);
            background: #fff;
        }

        .avatar-uploader .avatar-preview-wrap {
            position: relative;
            flex-shrink: 0;
        }

        #preview-image {
            width: 96px;
            height: 96px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #fff;
            box-shadow: 0 6px 16px rgba(10, 65, 71, .2);
            transition: transform .25s ease;
        }

        #preview-image:hover {
            transform: scale(1.05);
        }

        .avatar-uploader .avatar-fields {
            flex: 1;
        }

        .avatar-uploader input[type="file"] {
            border: none;
            background: transparent;
            font-size: .85rem;
            padding: 4px 0;
        }

        .avatar-hint {
            color: var(--rn-ink-500);
            font-size: .78rem;
            margin: 4px 0 0;
        }

        .settings-save-bar {
            display: flex;
            justify-content: flex-end;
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
    </style>
@endsection

@section('content')

    <section class="content py-4">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8 col-lg-7 m-auto">

                    <div class="settings-header">
                        <h1><i class="fas fa-user-circle mr-2"></i>Profile Settings</h1>
                        <p>Update your name, contact details, and profile photo.</p>
                    </div>

                    <div class="card settings-section">
                        <div class="card-header">
                            <span class="icon-badge"><i class="fas fa-id-badge"></i></span>
                            <h3 class="card-title">Account Information</h3>
                        </div>

                        <form id="quickForm" action="{{ route('admin.profile.settings.update') }}" method="POST"
                            enctype="multipart/form-data">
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

                                <div class="row">
                                    <div class="col-lg-6 form-group">
                                        <label for="name">Name</label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                                            name="name" id="name" value="{{ auth('admin')->user()->name }}"
                                            required>
                                        @error('name')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-lg-6 form-group">
                                        <label for="phone">Phone</label>
                                        <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                            name="phone" id="phone" value="{{ auth('admin')->user()->phone }}"
                                            required>
                                        @error('phone')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-lg-12 form-group">
                                        <label for="email">Email</label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                                            name="email" id="email" value="{{ auth('admin')->user()->email }}"
                                            required>
                                        @error('email')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-lg-12 form-group mb-0">
                                        <label>Profile Image</label>
                                        <div class="avatar-uploader">
                                            <div class="avatar-preview-wrap">
                                                <img id="preview-image"
                                                    src="{{ auth('admin')->user()->image ? Storage::url(auth('admin')->user()->image) : '' }}"
                                                    alt="Current Profile Image"
                                                    style="{{ auth('admin')->user()->image ? '' : 'display:none;' }}">
                                            </div>
                                            <div class="avatar-fields">
                                                <input type="file"
                                                    class="form-control @error('image') is-invalid @enderror" name="image"
                                                    id="image" accept="image/*">
                                                @error('image')
                                                    <span class="text-danger d-block">{{ $message }}</span>
                                                @enderror
                                                <p class="avatar-hint mb-0">Square image recommended, at least 200x200px.
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <!-- /.card-body -->

                            <div class="settings-save-bar">
                                <button type="submit" class="btn btn-rn-save"><i class="fa fa-save mr-1"></i>
                                    Update</button>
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
        document.getElementById('image').addEventListener('change', function(event) {
            const preview = document.getElementById('preview-image');
            const file = event.target.files[0];

            if (file) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }

                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
            }
        });
    </script>
@endsection

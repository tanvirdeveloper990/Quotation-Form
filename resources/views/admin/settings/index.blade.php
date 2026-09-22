@extends('admin.layouts.app')

@section('title')
    Settings
@endsection

@section('css')
    <style>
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
            animation: rn-settings-in .5s ease both;
        }

        .settings-section:nth-of-type(1) {
            animation-delay: .05s;
        }

        .settings-section:nth-of-type(2) {
            animation-delay: .12s;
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
            color: #fff;
        }

        .settings-section .card-title {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 1.02rem;
            line-height: 1.3 !important;
            color: #fff;
        }

        .settings-section .card-body {
            padding: 24px;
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

        .media-upload {
            border: 1.5px dashed #CDE7E5;
            border-radius: 12px;
            padding: 16px;
            text-align: center;
            background: var(--rn-mint-50);
            transition: border-color .2s ease, background .2s ease;
            height: 100%;
        }

        .media-upload:hover {
            border-color: var(--rn-teal-400);
            background: #fff;
        }

        .media-upload label {
            display: block;
            width: 100%;
        }

        .media-upload .media-preview {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 10px;
            margin: 10px auto 4px;
            box-shadow: 0 4px 12px rgba(10, 65, 71, .15);
            display: block;
            transition: transform .25s ease;
        }

        .media-upload .media-preview:hover {
            transform: scale(1.04);
        }

        .media-upload input[type="file"] {
            border: none;
            background: transparent;
            font-size: .82rem;
            padding: 4px 0;
        }

        .settings-save-bar {
            position: sticky;
            bottom: 0;
            z-index: 5;
            background: #fff;
            border-top: 1px solid var(--rn-mint-100);
            padding: 14px 22px;
            border-radius: 0 0 14px 14px;
            box-shadow: 0 -6px 18px rgba(10, 65, 71, .08);
            display: flex;
            justify-content: flex-end;
            gap: 10px;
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

        .section-required-note {
            color: var(--rn-ink-500);
            font-size: .8rem;
        }
    </style>
@endsection

@section('content')
    <section class="content pt-4">
        <div class="container-fluid">

            <div class="settings-header">
                <h1><i class="fas fa-building mr-2"></i>Company Settings</h1>
                <p>Ei information ta tomar shokol Quotation-er header-e (logo, company name, address, contact) dekhabe.</p>
            </div>

            <form id="quickForm" action="{{ route('admin.settings.update', $data->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- ===================== COMPANY INFORMATION ===================== --}}
                <div class="card settings-section">
                    <div class="card-header">
                        <span class="icon-badge"><i class="fas fa-building"></i></span>
                        <h3 class="card-title">Company Information</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-6 form-group">
                                <label for="company_name">Company Name <span class="text-danger">*</span></label>
                                <input required value="{{ old('company_name', $data->company_name) }}" type="text"
                                    name="company_name"
                                    class="form-control @error('company_name') is-invalid @enderror" id="company_name"
                                    placeholder="e.g. M/S.S. Power Engineering">
                                @error('company_name')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-lg-6 form-group">
                                <label for="company_tagline">Tagline <span class="text-black-50">(Optional)</span></label>
                                <input value="{{ old('company_tagline', $data->company_tagline) }}" type="text"
                                    name="company_tagline"
                                    class="form-control @error('company_tagline') is-invalid @enderror"
                                    id="company_tagline" placeholder="e.g. All Power Solutions Since-2019">
                                @error('company_tagline')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-lg-12 form-group">
                                <label for="company_address">Office Address</label>
                                <textarea name="company_address" id="company_address" rows="2"
                                    class="form-control @error('company_address') is-invalid @enderror"
                                    placeholder="e.g. House # 19, Road # 07, Block # J, Banasree, Rampura, Dhaka-1219">{{ old('company_address', $data->company_address) }}</textarea>
                                @error('company_address')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-lg-6 form-group">
                                <label for="company_phone">Phone / Cell</label>
                                <input value="{{ old('company_phone', $data->company_phone) }}" type="text"
                                    name="company_phone"
                                    class="form-control @error('company_phone') is-invalid @enderror" id="company_phone"
                                    placeholder="+8801XXXXXXXXX, +8801XXXXXXXXX">
                                @error('company_phone')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-lg-6 form-group">
                                <label for="company_email">Email <span class="text-black-50">(comma diye multiple email deya jabe)</span></label>
                                <input value="{{ old('company_email', $data->company_email) }}" type="text"
                                    name="company_email"
                                    class="form-control @error('company_email') is-invalid @enderror" id="company_email"
                                    placeholder="info@company.com, service@company.com">
                                @error('company_email')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-lg-6 form-group">
                                <label for="company_website">Website</label>
                                <input value="{{ old('company_website', $data->company_website) }}" type="text"
                                    name="company_website"
                                    class="form-control @error('company_website') is-invalid @enderror"
                                    id="company_website" placeholder="www.yourcompany.com">
                                @error('company_website')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ===================== BRANDING ===================== --}}
                <div class="card settings-section">
                    <div class="card-header">
                        <span class="icon-badge"><i class="fas fa-image"></i></span>
                        <h3 class="card-title">Branding</h3>
                    </div>
                    <div class="card-body">
                        <p class="section-required-note mb-3">
                            <strong>Logo</strong> — Quotation/PDF-er header-e (top-left) dekhabe. &nbsp;
                            <strong>Favicon</strong> — browser tab-e chhoto icon hishebe dekhabe.
                        </p>
                        <div class="row">
                            <div class="col-lg-4 form-group">
                                <div class="media-upload">
                                    <label for="logo">Company Logo</label>
                                    <img id="preview-logo" class="media-preview"
                                        src="{{ $data->logo ? Storage::url($data->logo) : '' }}"
                                        style="{{ $data->logo ? '' : 'display:none;' }}" alt="Logo preview">
                                    <input type="file" name="logo" accept="image/*"
                                        class="form-control @error('logo') is-invalid @enderror" id="logo">
                                    @error('logo')
                                        <span class="text-danger d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-4 form-group">
                                <div class="media-upload">
                                    <label for="favicon">Favicon</label>
                                    <img id="preview-favicon" class="media-preview"
                                        src="{{ $data->favicon ? Storage::url($data->favicon) : '' }}"
                                        style="{{ $data->favicon ? '' : 'display:none;' }}" alt="Favicon preview">
                                    <input type="file" name="favicon" accept="image/*"
                                        class="form-control @error('favicon') is-invalid @enderror" id="favicon">
                                    @error('favicon')
                                        <span class="text-danger d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="settings-save-bar">
                        <button type="submit" class="btn btn-rn-save"><i class="fa fa-save mr-1"></i> Save
                            Changes</button>
                    </div>
                </div>

            </form>
        </div>
    </section>
@endsection

@section('script')
    <script>
        (function() {
            const fields = ['logo', 'favicon'];

            fields.forEach(function(fieldId) {
                const input = document.getElementById(fieldId);
                const preview = document.getElementById('preview-' + fieldId);
                if (!input || !preview) return;

                input.addEventListener('change', function(event) {
                    const file = event.target.files[0];
                    if (!file) {
                        preview.style.display = 'none';
                        return;
                    }
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                });
            });
        })();
    </script>
@endsection
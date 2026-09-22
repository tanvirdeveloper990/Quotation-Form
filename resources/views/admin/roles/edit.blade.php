@extends('admin.layouts.app')

@section('title')
    Update Roles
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
            padding: 24px 32px;
            color: #fff;
            margin-bottom: 22px;
            box-shadow: 0 10px 28px rgba(10, 65, 71, .18);
            animation: rn-settings-in .5s ease both;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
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
            font-size: 1.5rem;
        }

        .settings-header p {
            margin: 4px 0 0;
            color: rgba(255, 255, 255, .8);
            font-size: .9rem;
        }

        .btn-rn-back {
            background: rgba(255, 255, 255, .12) !important;
            border: 1.5px solid rgba(255, 255, 255, .5) !important;
            color: #fff !important;
            border-radius: 9px;
            padding: 9px 18px;
            font-weight: 600 !important;
            transition: background .18s ease, transform .18s ease;
            position: relative;
            z-index: 1;
        }

        .btn-rn-back:hover {
            background: rgba(255, 255, 255, .22) !important;
            color: #fff !important;
            transform: translateY(-2px);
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
            padding: 26px;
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

        /* ---- Select-all toggle ---- */
        .select-all-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .select-all-wrap label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            margin: 0;
        }

        .select-all-wrap input[type="checkbox"] {
            width: 17px;
            height: 17px;
            accent-color: var(--rn-teal-600);
            cursor: pointer;
        }

        /* ---- Permission toggle chips ---- */
        .perm-toggle {
            position: relative;
        }

        .perm-toggle input[type="checkbox"] {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            margin: 0;
            cursor: pointer;
            z-index: 2;
        }

        .perm-toggle .chip {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 9px 12px;
            border: 1.5px solid #DCEBEA;
            border-radius: 10px;
            background: var(--rn-mint-50);
            font-size: .84rem;
            font-weight: 500;
            color: var(--rn-ink-900);
            transition: border-color .18s ease, background .18s ease, color .18s ease;
        }

        .perm-toggle .chip i {
            color: var(--rn-coral-500);
            font-size: .8rem;
            opacity: 0;
            transition: opacity .18s ease;
            width: 12px;
        }

        .perm-toggle input[type="checkbox"]:checked~.chip {
            background: var(--rn-coral-500);
            border-color: var(--rn-coral-500);
            color: #fff;
        }

        .perm-toggle input[type="checkbox"]:checked~.chip i {
            color: #fff;
            opacity: 1;
        }

        .settings-save-bar {
            display: flex;
            justify-content: flex-end;
            padding: 16px 26px;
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
    <section class="content pt-4">
        <div class="container-fluid">

            <div class="settings-header">
                <div>
                    <h1><i class="fas fa-user-tag mr-2"></i>Update Role</h1>
                    <p>Rename this role or adjust its permissions.</p>
                </div>
                @can('view role')
                    <a href="{{ route('admin.roles.index') }}" class="btn btn-rn-back">
                        <i class="fa fa-angle-left mr-1"></i> Back
                    </a>
                @endcan
            </div>

            <div class="card settings-section">
                <div class="card-header">
                    <span class="icon-badge"><i class="fas fa-tag"></i></span>
                    <h3 class="card-title">Role Details</h3>
                </div>

                <form id="quickForm" action="{{ route('admin.roles.update', $role->id) }}" method="POST">
                    @csrf
                    @method('put')

                    <div class="card-body">
                        <div class="row">
                            <div class="form-group col-md-12">
                                <label>Roles Name <span class="text-danger">*</span></label>
                                <input type="text" name="name"
                                    class="form-control @error('name') is-invalid @enderror" value="{{ $role->name }}"
                                    required>
                                @error('name')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-md-12 mb-0">
                                <div class="select-all-wrap">
                                    <label><strong>Permissions <span class="text-black-50">(Optional)</span></strong>
                                    </label>
                                    <label>
                                        <input type="checkbox" id="select-all-permissions">
                                        Select All
                                    </label>
                                </div>
                                <div class="row">
                                    @foreach ($permissions as $permission)
                                        <div class="col-md-3 mb-3">
                                            <div class="perm-toggle">
                                                <input type="checkbox" class="permission-checkbox"
                                                    id="permission_{{ $permission->id }}" name="permissions[]"
                                                    value="{{ $permission->name }}"
                                                    {{ in_array($permission->name, $rolePermissions) ? 'checked' : '' }}>
                                                <label class="chip" for="permission_{{ $permission->id }}">
                                                    <i class="fas fa-check"></i>
                                                    {{ ucwords(str_replace('-', ' ', $permission->name)) }}
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                @error('permissions')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="settings-save-bar">
                        <button type="submit" class="btn btn-rn-save"><i class="fa fa-edit mr-1"></i> Update</button>
                    </div>
                </form>
            </div>

        </div>
    </section>
@endsection

@section('script')
    <script>
        $('#select-all-permissions').on('change', function() {
            $('.permission-checkbox').prop('checked', this.checked);
        });

        $('.permission-checkbox').on('change', function() {
            $('#select-all-permissions').prop('checked',
                $('.permission-checkbox:checked').length === $('.permission-checkbox').length);
        });

        $(document).ready(function() {
            $('#select-all-permissions').prop('checked',
                $('.permission-checkbox:checked').length === $('.permission-checkbox').length);
        });
    </script>
@endsection

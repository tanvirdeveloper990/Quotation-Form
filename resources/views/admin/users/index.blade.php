@extends('admin.layouts.app')

@section('title')
    User List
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

        .btn-rn-add {
            background: linear-gradient(135deg, var(--rn-coral-500), var(--rn-coral-600)) !important;
            border: none !important;
            color: #fff !important;
            border-radius: 9px;
            padding: 10px 20px;
            font-weight: 600 !important;
            box-shadow: 0 6px 16px rgba(225, 85, 79, .3);
            transition: transform .18s ease, box-shadow .18s ease;
            position: relative;
            z-index: 1;
        }

        .btn-rn-add:hover {
            transform: translateY(-2px);
            color: #fff !important;
            box-shadow: 0 10px 22px rgba(225, 85, 79, .38);
        }

        .rn-table-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(10, 65, 71, .08);
            overflow: hidden;
            animation: rn-settings-in .55s ease both .1s;
        }

        .rn-table-card .card-body {
            padding: 22px;
        }

        .rn-table thead th {
            background: var(--rn-teal-900);
            color: #fff;
            border: none;
            font-weight: 600;
            font-size: .85rem;
            text-transform: uppercase;
            letter-spacing: .03em;
            vertical-align: middle;
        }

        .rn-table tbody tr {
            transition: background-color .15s ease;
        }

        .rn-table tbody tr:hover {
            background-color: var(--rn-mint-50) !important;
        }

        .rn-table td {
            vertical-align: middle;
            font-size: .9rem;
            color: var(--rn-ink-900);
        }

        .role-chip {
            display: inline-block;
            background: var(--rn-mint-100);
            color: var(--rn-teal-700);
            border: 1px solid var(--rn-teal-400);
            padding: 3px 10px;
            border-radius: 20px;
            font-size: .75rem;
            font-weight: 600;
            margin: 2px;
        }

        .btn-rn-icon {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .btn-rn-edit {
            background: var(--rn-teal-600) !important;
            color: #fff !important;
        }

        .btn-rn-delete {
            background: var(--rn-coral-500) !important;
            color: #fff !important;
        }

        .btn-rn-icon:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(10, 65, 71, .2);
            color: #fff !important;
        }
    </style>
@endsection

@section('content')
    <section class="content pt-4">
        <div class="container-fluid">

            <div class="settings-header">
                <div>
                    <h1><i class="fas fa-users mr-2"></i>User List</h1>
                    <p>Manage admin accounts and their assigned roles.</p>
                </div>
                @can('create user')
                    <a href="{{ route('admin.users.create') }}" class="btn btn-rn-add">
                        <i class="fa fa-plus mr-1"></i> Add User
                    </a>
                @endcan
            </div>

            <div class="card rn-table-card">
                <div class="card-body">
                    <table id="example1" class="table table-bordered rn-table">
                        <thead>
                            <tr>
                                <th>Sl</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                @can('view user')
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>
                                            @foreach ($user->roles as $role)
                                                <span class="role-chip">{{ $role->name }}</span>
                                            @endforeach
                                        </td>
                                        <td class="text-center">
                                            @can('edit user')
                                                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn-rn-icon btn-rn-edit"
                                                    title="Edit">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                            @endcan
                                            @can('delete user')
                                                <form id="delete-form-{{ $user->id }}"
                                                    action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                                                    style="display: none;">
                                                    @csrf @method('DELETE')
                                                </form>
                                                <a href="#" class="btn-rn-icon btn-rn-delete delete-btn"
                                                    data-id="{{ $user->id }}" title="Delete">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            @endcan
                                        </td>
                                    </tr>
                                @endcan
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </section>
@endsection

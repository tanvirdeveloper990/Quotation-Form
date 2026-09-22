<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ route('admin.dashboard') }}" class="brand-link d-flex align-items-center">
        <img src="{{ Storage::url(Auth::guard('admin')->user()->image) }}" alt="Admin"
            class="brand-image img-circle elevation-3" style="opacity: .9; border: 2px solid rgba(255,255,255,.25);">
        <span class="brand-text font-weight-light">
            {{ Auth::guard('admin')->user()->name ?? 'Admin' }}
        </span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">

        <!-- Sidebar user panel (optional small subtitle under brand) -->
        <div class="px-3 pt-2 pb-1" style="opacity:.6;">
            <small style="color:#fff; letter-spacing:.05em; font-size:.68rem; text-transform:uppercase;">
                {{ config('app.name') }}
            </small>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                data-accordion="false">

                @can('view dashboard')
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}"
                            class="nav-link {{ Route::is('admin.dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-th-large"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                @endcan

                <!-- Quotations -->
                @can('view quotation')
                    <li class="nav-item">
                        <a href="{{ route('admin.quotations.index') }}"
                            class="nav-link {{ Route::is('admin.quotations.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-file-invoice-dollar"></i>
                            <p>Projects</p>
                        </a>
                    </li>
                @endcan

                @can('view setting')
                    <li class="nav-item">
                        <a href="{{ route('admin.settings.index') }}"
                            class="nav-link {{ Route::is('admin.settings.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-cog"></i>
                            <p>Settings</p>
                        </a>
                    </li>
                @endcan

                <!-- User Management -->
                @can(['view role', 'view user'])
                    {{--<li class="nav-item {{ Route::is('admin.roles.*') || Route::is('admin.users.*') ? 'menu-open' : '' }}">
                        <a href="#"
                            class="nav-link {{ Route::is('admin.roles.*') || Route::is('admin.users.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-user-shield"></i>
                            <p>
                                User Management
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            @can('view user')
                                <li class="nav-item">
                                    <a href="{{ route('admin.users.index') }}"
                                        class="nav-link {{ Route::is('admin.users.*') ? 'active' : '' }}">
                                        <i class="fas fa-users nav-icon"></i>
                                        <p>Users</p>
                                    </a>
                                </li>
                            @endcan
                            @can('view role')
                                <li class="nav-item">
                                    <a href="{{ route('admin.roles.index') }}"
                                        class="nav-link {{ Route::is('admin.roles.*') ? 'active' : '' }}">
                                        <i class="fas fa-user-tag nav-icon"></i>
                                        <p>Roles</p>
                                    </a>
                                </li>
                            @endcan
                        </ul>
                    </li>--}}
                @endcan

            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
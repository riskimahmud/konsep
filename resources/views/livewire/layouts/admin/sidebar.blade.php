<aside class="main-sidebar elevation-4 sidebar-{{ $data->dark_mode ? 'dark' : 'light' }}-{{ $data->color }}">
    <!-- Brand Logo -->
    <a href="#" class="brand-link navbar-{{ $data->color }}">
        <img src="{{ $data->photo_url == '-' ? asset('/storage/website/alfaicon.svg') : asset('/storage/' . $data->photo_url) }}"
            alt="{{ $data->name }}" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text ">{{ $data->name }}</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column nav-compact nav-child-indent nav-flat"
                data-widget="treeview" role="menu" data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
       with font-awesome or any other icon font library -->
                @can('Dashboard-Index')
                    <li class="nav-item">
                        <a data-turbolinks="false" href="{{ route('auth.dashboard.index') }}"
                            class="nav-link {{ request()->routeIs('auth.dashboard.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>
                                Dashboard
                            </p>
                        </a>
                    </li>
                @endcan

                @can('Pos-Menu')
                    <li class="nav-header">POS MENU</li>
                    @can('Dashboard-Pos-Index')
                        <li class="nav-item">
                            <a data-turbolinks="false" href="{{ route('auth.pos.dashboard.index') }}"
                                class="nav-link {{ request()->routeIs('auth.pos.dashboard.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-chart-line"></i>
                                <p>
                                    Dashboard
                                </p>
                            </a>
                        </li>
                    @endcan
                    @can('Banner-Pos-Index')
                        <li class="nav-item">
                            <a data-turbolinks="false" href="{{ route('auth.pos.banner.index') }}"
                                class="nav-link {{ request()->routeIs('auth.pos.banner.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-images"></i>
                                <p>
                                    Banner
                                </p>
                            </a>
                        </li>
                    @endcan
                    @can('Banner-Barcode-Pos-Index')
                        <li class="nav-item">
                            <a data-turbolinks="false" href="{{ route('auth.pos.barcode.index') }}"
                                class="nav-link {{ request()->routeIs('auth.pos.barcode.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-images"></i>
                                <p>
                                    Banner Barcode
                                </p>
                            </a>
                        </li>
                    @endcan

                    @can('Menu-Pos-Index')
                        <li class="nav-item">
                            <a data-turbolinks="false" href="{{ route('auth.pos.menu.index') }}"
                                class="nav-link {{ request()->routeIs('auth.pos.menu.*') ? 'active' : '' }}">
                                <i class="nav-icon fab fa-elementor"></i>
                                <p>
                                    Menu
                                </p>
                            </a>
                        </li>
                    @endcan

                    @can('Dinning-Table-Pos-Index')
                        <li class="nav-item">
                            <a data-turbolinks="false" href="{{ route('auth.pos.table.index') }}"
                                class="nav-link {{ request()->routeIs('auth.pos.table.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-couch"></i>
                                <p>
                                    Meja
                                </p>
                            </a>
                        </li>
                    @endcan

                    @can('Billing-Pos-Index')
                        <li class="nav-item">
                            <a data-turbolinks="false" href="{{ route('auth.pos.billing.index') }}"
                                class="nav-link {{ request()->routeIs('auth.pos.billing.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-concierge-bell"></i>
                                <p>
                                    Billing
                                </p>
                            </a>
                        </li>
                    @endcan

                    @can('Report-Pos-Menu')
                        <li class="nav-item has-treeview {{ request()->routeIs('auth.pos.report.*') ? 'menu-open' : '' }}">
                            <a href="#" class="nav-link {{ request()->routeIs('auth.pos.report.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-chart-bar"></i>
                                <p>
                                    Laporan
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>

                            @can('Report-Dashboard-Pos-Index')
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a data-turbolinks="false" href="{{ route('auth.pos.report.dashboard.index') }}"
                                            class="nav-link {{ request()->routeIs('auth.pos.report.dashboard.*') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Dashboard</p>
                                        </a>
                                    </li>
                                </ul>
                            @endcan

                            @can('Report-Income-Pos-Index')
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a data-turbolinks="false" href="{{ route('auth.pos.report.income.index') }}"
                                            class="nav-link {{ request()->routeIs('auth.pos.report.income.*') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Pemasukan</p>
                                        </a>
                                    </li>
                                </ul>
                            @endcan

                            @can('Report-Expenditure-Pos-Index')
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a data-turbolinks="false" href="{{ route('auth.pos.report.expenditure.index') }}"
                                            class="nav-link {{ request()->routeIs('auth.pos.report.expenditure.*') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Pengeluaran</p>
                                        </a>
                                    </li>
                                </ul>
                            @endcan
                        </li>
                    @endcan
                @endcan
                
                @can('Blog-Menu')
                    <li class="nav-header">BLOG MENU</li>
                    @can('Dashboard-Blog-Index')
                        <li class="nav-item">
                            <a data-turbolinks="false" href="{{ route('auth.blog.dashboard.index') }}"
                                class="nav-link {{ request()->routeIs('auth.blog.dashboard.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-chart-line"></i>
                                <p>
                                    Dashboard
                                </p>
                            </a>
                        </li>
                    @endcan
                    @can('Post-Blog-Index')
                        <li class="nav-item">
                            <a data-turbolinks="false" href="{{ route('auth.blog.post.index') }}"
                                class="nav-link {{ request()->routeIs('auth.blog.post.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-asterisk"></i>
                                <p>
                                    Blog Post
                                </p>
                            </a>
                        </li>
                    @endcan
                @endcan

                @can('User-Menu')
                    <li class="nav-header">USER MENU</li>

                    @can('Account-Menu')
                        <li class="nav-item has-treeview {{ request()->routeIs('auth.account.user.*') ? 'menu-open' : '' }}">
                            <a href="#" class="nav-link {{ request()->routeIs('auth.account.user.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-users"></i>
                                <p>
                                    Account
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>

                            @can('User-Admin-Index')
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a data-turbolinks="false" href="{{ route('auth.account.user.admin.index') }}"
                                            class="nav-link {{ request()->routeIs('auth.account.user.admin.*') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>User Admin</p>
                                        </a>
                                    </li>
                                </ul>
                            @endcan

                            @can('User-Member-Index')
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a data-turbolinks="false" href="{{ route('auth.account.user.member.index') }}"
                                            class="nav-link {{ request()->routeIs('auth.account.user.member.*') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>User Member</p>
                                        </a>
                                    </li>
                                </ul>
                            @endcan

                            @can('User-Billing-Index')
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a data-turbolinks="false" href="{{ route('auth.account.user.billing.index') }}"
                                            class="nav-link {{ request()->routeIs('auth.account.user.billing.*') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>User Billing</p>
                                        </a>
                                    </li>
                                </ul>
                            @endcan
                        </li>
                    @endcan

                    @can('Access-Menu')
                        <li class="nav-item has-treeview {{ request()->routeIs('auth.access.*') ? 'menu-open' : '' }}">
                            <a href="#" class="nav-link {{ request()->routeIs('auth.access.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-unlock-alt"></i>
                                <p>
                                    Access
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>

                            @can('Role-Index')
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="{{ route('auth.access.role.index') }}"
                                            class="nav-link {{ request()->routeIs('auth.access.role.*') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Role</p>
                                        </a>
                                    </li>
                                </ul>
                            @endcan

                            @can('Permission-Index')
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="{{ route('auth.access.permission.index') }}"
                                            class="nav-link {{ request()->routeIs('auth.access.permission.*') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Permission</p>
                                        </a>
                                    </li>
                                </ul>
                            @endcan
                        </li>
                    @endcan
                @endcan

                @can('Setting-Menu')
                    <li class="nav-header">SETTINGS MENU</li>

                    @can('System-Menu')
                        <li class="nav-item has-treeview {{ request()->routeIs('auth.system.*') ? 'menu-open' : '' }}">
                            <a href="#" class="nav-link {{ request()->routeIs('auth.system.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-cog"></i>
                                <p>
                                    System
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>

                            @can('Website-Index')
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="{{ route('auth.system.website.index') }}"
                                            class="nav-link {{ request()->routeIs('auth.system.website.*') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Website</p>
                                        </a>
                                    </li>
                                </ul>
                            @endcan

                            @can('Log-Activity-Index')
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="{{ route('auth.system.logactivity.index') }}"
                                            class="nav-link {{ request()->routeIs('auth.system.logactivity.*') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Log Activity</p>
                                        </a>
                                    </li>
                                </ul>
                            @endcan
                        </li>
                    @endcan
                @endcan
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>

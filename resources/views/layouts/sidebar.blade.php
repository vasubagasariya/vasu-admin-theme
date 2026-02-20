@php
    $userName = 'Vasu';
    $userRole = 'Admin';
@endphp

<aside class="main-sidebar best-sidebar">
    <div class="sidebar">

        {{-- USER CARD (OLD DESIGN SAME) --}}
        <div class="best-user">
            <img
                src="https://ui-avatars.com/api/?name={{ urlencode($userName) }}&background=667eea&color=ffffff&size=128&bold=true">
            <div>
                <div class="user-name">{{ $userName }}</div>
                <div class="user-role">{{ ucwords(str_replace('_', ' ', $userRole)) }}</div>
            </div>
        </div>

        <nav>
            <ul class="nav nav-sidebar flex-column best-nav " data-widget="treeview" data-accordion="false">
                <li class="nav-section">Main Menu</li>
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-chart-line"></i>
                        <p>Full Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('table') }}" class="nav-link {{ request()->routeIs('table') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-table"></i>
                        <p>Table View</p>
                    </a>
                </li>
                <li class="nav-section">Leads</li>
                <li class="nav-item {{ request()->is('leads*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-user"></i>
                        <p>
                            Leads
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="" class="nav-link {{ request()->routeIs('leads.create') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-plus-circle"></i>
                                <p>Create Lead</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href=""
                                class="nav-link {{ request()->routeIs('leads.index') || (request()->routeIs('leads.show') && request('leadType') !== 'my')
                                    ? 'active'
                                    : '' }}">
                                <i class="nav-icon fas fa-list"></i>
                                <p>All Leads</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href=""
                                class="nav-link {{ request()->routeIs('leads.my') || (request()->routeIs('leads.show') && request('leadType') === 'my')
                                    ? 'active'
                                    : '' }}">
                                <i class="nav-icon fas fa-user"></i>
                                <p>
                                    Converted Leads
                                </p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href=""
                                class="nav-link {{ request()->routeIs('leads.approved') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-check-circle"></i>
                                <p>Approved Leads</p>
                            </a>
                        </li>


                    </ul>
                </li>

                <li class="nav-section">Management</li>

                <li class="nav-item">
                    <a href="" class="nav-link {{ request()->routeIs('admin.spare-parts.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-cogs"></i>
                        <p>Spare Parts</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="" class="nav-link {{ request()->routeIs('admin.machines.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-industry"></i>
                        <p>Machines</p>
                    </a>
                </li>
                <li class="nav-section">Reports</li>
                <li class="nav-item">
                    <a href=""
                        class="nav-link {{ request()->routeIs('admin.reports.*') && !request()->routeIs('admin.reports.replacements') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-chart-bar"></i>
                        <p>Reports</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
    <style>
        .sidebar-logout {
            margin-top: 15px;
        }

        .logout-link {
            display: flex;
            align-items: center;
            padding: 10px 15px;
            font-weight: 500;
            color: #dc3545;
            border-radius: 6px;
            transition: all 0.2s ease;
        }

        .logout-link i {
            font-size: 22px;
            margin-right: 8px;
        }

        .logout-link:hover {
            background-color: rgba(220, 53, 69, 0.08);
            text-decoration: none;
            color: #c82333;
        }

        .logout-link {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            color: #dc3545;
            padding: 2px 0;
        }
    </style>
    <div class="sidebar-logout">
        <a href="javascript:void(0)" class="nav-link logout-link" onclick="confirmLogout()">
            <i class="fas fa-sign-out-alt me-2"></i>
            <span>Logout</span>
        </a>


    </div>

</aside>

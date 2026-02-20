@php
    $userName = 'Vasu';
    $userRole = 'Admin';
@endphp
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#">
                <i class="fas fa-bars"></i>
            </a>
        </li>
    </ul>

    <ul class="navbar-nav ml-auto">
        <li class="nav-item">
            <span class="nav-link">
                {{ $userName }} ({{ $userRole }})
            </span>
        </li>
        <li class="nav-item">
            <a href="javascript:void(0)" class="nav-link text-danger" onclick="confirmLogout()">
                <i class="fas fa-sign-out-alt"></i>
            </a>

            <form id="logout-form" action="" method="POST" style="display:none;">
                @csrf
            </form>

        </li>
    </ul>
</nav>

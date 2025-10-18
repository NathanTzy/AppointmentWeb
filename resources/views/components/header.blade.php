<div class="navbar-bg"></div>
<nav class="navbar navbar-expand-lg main-navbar">
    <div class="container-fluid d-flex justify-content-end">

        <ul class="ml-auto navbar-nav align-items-center">
            <li class="nav-item dropdown">
                <a href="#" data-toggle="dropdown"
                   class="nav-link dropdown-toggle nav-link-lg nav-link-user d-flex align-items-center">
                    <img alt="image" src="{{ asset('img/avatar/avatar-1.png') }}" class="mr-2 rounded-circle" width="35">
                    <div class="d-sm-none d-lg-inline-block">Hi, {{ Auth::user()->name }}</div>
                </a>

                <div class="shadow-sm dropdown-menu dropdown-menu-right">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item has-icon text-danger">
                            <i class="mr-1 fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </li>
        </ul>

    </div>
</nav>

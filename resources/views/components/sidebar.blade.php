<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand">
            <a href="index.html">Stisla</a>
        </div>
        <div class="sidebar-brand sidebar-brand-sm">
            <a href="index.html">St</a>
        </div>
        <ul class="sidebar-menu">
            @if (Auth::check() && Auth::user()->role === 'admin')
                <li class="menu-header">Dashboard</li>
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link has-dropdown"><i class="fas fa-fire"></i><span>Dashboard</span></a>
                    <ul class="dropdown-menu">
                        <li class="#">
                            <a class="nav-link" href="{{ route('appointment.index') }}">List Appointments</a>
                        </li>
                        <li class="#">
                            <a class="nav-link" href="{{ route('appointment.recap') }}">Recap Appointments</a>
                        </li>
                    </ul>
                </li> 
            @endif

            <li class='#'>
                <a class="nav-link" href="{{ route('appointment.create') }}"><i class="fas fa-pen"></i> Create
                    Appointment</a>
            </li>
            <li class="#">
                <a class="nav-link" href="{{ route('appointment.my') }}"><i class="fas fa-book"></i> My Appointments</a>
            </li>


        </ul>


    </aside>
</div>

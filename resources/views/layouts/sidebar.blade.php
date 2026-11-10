<aside class="sas-sidebar">
    <div class="sas-logo-box">
        <a href="{{ route('dashboard') }}" class="sas-logo-link">
            <span class="sas-logo-big">SAS</span>
            <span class="sas-logo-text">Student Attendance</span>
        </a>
    </div>

    <nav class="sas-nav">
        <a href="{{ route('dashboard') }}" class="sas-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ route('class-rooms.index') }}" class="sas-nav-link {{ request()->routeIs('class-rooms.*') ? 'active' : '' }}">
            <i class="bi bi-door-open"></i> Classes
        </a>
        <a href="{{ route('students.index') }}" class="sas-nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Students
        </a>
        <a href="{{ route('attendances.index') }}" class="sas-nav-link {{ request()->routeIs('attendances.*') ? 'active' : '' }}">
            <i class="bi bi-calendar-check"></i> Attendance
        </a>
        <a href="{{ route('reports.index') }}" class="sas-nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart"></i> Reports
        </a>
    </nav>

    <div class="sas-user-box">
        <div class="sas-user-info">
            <div class="sas-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            <div>
                <div class="sas-user-name">{{ Auth::user()->name }}</div>
                <div class="sas-user-email">{{ Auth::user()->email }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sas-logout-btn">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>
</aside>
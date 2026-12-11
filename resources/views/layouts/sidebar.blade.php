<style>
    .sas-logout-liquid {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 11px 16px;
        border-radius: 14px;
        border: 1px solid rgba(248, 215, 218, 0.5);
        background: rgba(248, 215, 218, 0.18);
        backdrop-filter: blur(16px) saturate(180%);
        -webkit-backdrop-filter: blur(16px) saturate(180%);
        color: #fce4e4;
        font-size: 0.9rem;
        font-weight: 500;
        letter-spacing: 0.3px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: inset 0 1px 1px rgba(255,255,255,0.25), 0 4px 15px rgba(0,0,0,0.15);
        text-decoration: none;
    }
    .sas-logout-liquid:hover {
        background: rgba(248, 215, 218, 0.32);
        border-color: rgba(248, 215, 218, 0.75);
        color: #fff;
        transform: translateY(-2px);
        box-shadow: inset 0 1px 2px rgba(255,255,255,0.35), 0 8px 22px rgba(0,0,0,0.25);
    }
    .sas-logout-liquid i { font-size: 1rem; }
</style>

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
    <button type="submit" class="sas-logout-liquid">
        <i class="bi bi-box-arrow-right"></i> Logout
    </button>
</form>
    </div>
</aside>